<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_wallet(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('wallet.index'));

        $response->assertOk();
        $response->assertSee('Carteira');
        $response->assertSee('Depositar');
    }

    public function test_guest_cannot_access_wallet(): void
    {
        $this->get(route('wallet.index'))->assertRedirect(route('login'));
    }

    public function test_deposit_increases_balance(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from(route('wallet.index'))->post(route('wallet.deposit'), [
            'amount' => '25,50',
            'description' => 'Teste',
        ])->assertRedirect(route('wallet.index'));

        $this->assertSame(2550, $user->fresh()->wallet->balance_cents);
    }

    public function test_deposit_adds_to_negative_balance(): void
    {
        $user = User::factory()->create();
        $user->wallet->update(['balance_cents' => -1000]);

        $this->actingAs($user)->from(route('wallet.index'))->post(route('wallet.deposit'), [
            'amount' => '15,00',
        ])->assertRedirect(route('wallet.index'));

        $this->assertSame(500, $user->fresh()->wallet->balance_cents);
    }

    public function test_transfer_fails_with_insufficient_balance(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();

        $this->actingAs($a)->from(route('wallet.index'))->post(route('wallet.transfer'), [
            'recipient_email' => $b->email,
            'amount' => '10',
        ])->assertRedirect(route('wallet.index'))
            ->assertSessionHasErrors('amount');
    }

    public function test_transfer_moves_funds_between_users(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $a->wallet->update(['balance_cents' => 5000]);

        $this->actingAs($a)->from(route('wallet.index'))->post(route('wallet.transfer'), [
            'recipient_email' => $b->email,
            'amount' => '20,00',
            'description' => 'Pagamento',
        ])->assertRedirect(route('wallet.index'));

        $this->assertSame(3000, $a->fresh()->wallet->balance_cents);
        $this->assertSame(2000, $b->fresh()->wallet->balance_cents);
    }

    public function test_user_can_reverse_own_deposit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('wallet.deposit'), [
            'amount' => '50',
        ]);

        $deposit = WalletTransaction::query()
            ->where('type', WalletTransaction::TYPE_DEPOSIT)
            ->where('wallet_id', $user->wallet->id)
            ->firstOrFail();

        $this->actingAs($user)->from(route('wallet.index'))->post(
            route('wallet.transactions.reverse', $deposit),
            ['reason' => 'Teste estorno']
        )->assertRedirect(route('wallet.index'));

        $this->assertSame(0, $user->fresh()->wallet->balance_cents);
        $this->assertNotNull($deposit->fresh()->reversed_at);
    }

    public function test_transfer_can_be_reversed_by_participant(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $a->wallet->update(['balance_cents' => 1000]);

        $this->actingAs($a)->post(route('wallet.transfer'), [
            'recipient_email' => $b->email,
            'amount' => '10,00',
        ]);

        $in = WalletTransaction::query()
            ->where('wallet_id', $b->wallet->id)
            ->where('type', WalletTransaction::TYPE_TRANSFER_IN)
            ->firstOrFail();

        $this->actingAs($b)->post(route('wallet.transactions.reverse', $in))->assertRedirect(route('wallet.index'));

        $this->assertSame(1000, $a->fresh()->wallet->balance_cents);
        $this->assertSame(0, $b->fresh()->wallet->balance_cents);
    }

    public function test_transfer_reversal_fails_if_receiver_lacks_funds(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $c = User::factory()->create();
        $a->wallet->update(['balance_cents' => 1000]);

        $this->actingAs($a)->post(route('wallet.transfer'), [
            'recipient_email' => $b->email,
            'amount' => '10,00',
        ]);

        $in = WalletTransaction::query()
            ->where('wallet_id', $b->wallet->id)
            ->where('type', WalletTransaction::TYPE_TRANSFER_IN)
            ->firstOrFail();

        $this->actingAs($b)->post(route('wallet.transfer'), [
            'recipient_email' => $c->email,
            'amount' => '10,00',
        ]);

        $this->actingAs($a)->from(route('wallet.index'))->post(
            route('wallet.transactions.reverse', $in->fresh())
        )->assertRedirect(route('wallet.index'))
            ->assertSessionHasErrors('transaction');
    }

    public function test_user_cannot_reverse_foreign_deposit(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner)->post(route('wallet.deposit'), ['amount' => '5']);

        $deposit = WalletTransaction::query()
            ->where('wallet_id', $owner->wallet->id)
            ->where('type', WalletTransaction::TYPE_DEPOSIT)
            ->firstOrFail();

        $this->actingAs($other)->post(route('wallet.transactions.reverse', $deposit))
            ->assertForbidden();
    }
}
