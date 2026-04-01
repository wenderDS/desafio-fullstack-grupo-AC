<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function validRegistrationPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'cpf' => '529.982.247-25',
            'birth_date' => '1990-05-15',
            'password' => 'password-secure-1',
            'password_confirmation' => 'password-secure-1',
        ], $overrides);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
        $response->assertSee('Criar conta');
    }

    public function test_authenticated_user_cannot_visit_register(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('register'))->assertRedirect(route('dashboard'));
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register'), $this->validRegistrationPayload());

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'cpf' => '52998224725',
        ]);

        $this->assertTrue(
            User::where('email', 'test@example.com')->whereDate('birth_date', '1990-05-15')->exists()
        );
        
        $registered = User::query()->where('email', 'test@example.com')->first();
        $this->assertNotNull($registered);
        $this->assertDatabaseHas('wallets', [
            'user_id' => $registered->id,
            'balance_cents' => 0,
        ]);
    }

    public function test_registration_rejects_invalid_cpf(): void
    {
        $response = $this->from(route('register'))->post(route('register'), $this->validRegistrationPayload([
            'cpf' => '111.111.111-11',
        ]));

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('cpf');
    }

    public function test_registration_rejects_duplicate_cpf(): void
    {
        User::factory()->create(['cpf' => '52998224725']);

        $response = $this->from(route('register'))->post(route('register'), $this->validRegistrationPayload([
            'email' => 'outro@example.com',
        ]));

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('cpf');
    }
}
