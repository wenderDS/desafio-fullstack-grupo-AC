<?php

namespace App\Services;

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class WalletService
{
    public function deposit(Wallet $wallet, int $amountCents, User $initiator, ?string $description = null): WalletTransaction
    {
        if ($amountCents < 1) {
            throw ValidationException::withMessages(['amount' => ['O valor deve ser maior que zero.']]);
        }

        return DB::transaction(function () use ($wallet, $amountCents, $initiator, $description) {
            $locked = Wallet::query()->whereKey($wallet->id)->lockForUpdate()->firstOrFail();
            $newBalance = $locked->balance_cents + $amountCents;
            $locked->update(['balance_cents' => $newBalance]);

            return WalletTransaction::query()->create([
                'wallet_id' => $locked->id,
                'direction' => WalletTransaction::DIRECTION_CREDIT,
                'type' => WalletTransaction::TYPE_DEPOSIT,
                'amount_cents' => $amountCents,
                'balance_after_cents' => $newBalance,
                'batch_id' => null,
                'related_transaction_id' => null,
                'reversal_of_id' => null,
                'description' => $description,
                'initiated_by_user_id' => $initiator->id,
            ]);
        });
    }

    public function transfer(Wallet $fromWallet, Wallet $toWallet, int $amountCents, User $initiator, ?string $description = null): array
    {
        if ($amountCents < 1) {
            throw ValidationException::withMessages(['amount' => ['O valor deve ser maior que zero.']]);
        }

        if ($fromWallet->id === $toWallet->id) {
            throw ValidationException::withMessages(['recipient_email' => ['Escolha outra pessoa para transferir.']]);
        }

        return DB::transaction(function () use ($fromWallet, $toWallet, $amountCents, $initiator, $description) {
            $ids = [$fromWallet->id, $toWallet->id];
            sort($ids);
            Wallet::query()->whereKey($ids[0])->lockForUpdate()->firstOrFail();
            Wallet::query()->whereKey($ids[1])->lockForUpdate()->firstOrFail();

            $from = Wallet::query()->whereKey($fromWallet->id)->firstOrFail();
            $to = Wallet::query()->whereKey($toWallet->id)->firstOrFail();

            if ($from->balance_cents < $amountCents) {
                throw ValidationException::withMessages([
                    'amount' => ['Saldo insuficiente para esta transferência.'],
                ]);
            }

            $batchId = (string) Str::uuid();

            $fromNew = $from->balance_cents - $amountCents;
            $toNew = $to->balance_cents + $amountCents;

            $from->update(['balance_cents' => $fromNew]);
            $to->update(['balance_cents' => $toNew]);

            $out = WalletTransaction::query()->create([
                'wallet_id' => $from->id,
                'direction' => WalletTransaction::DIRECTION_DEBIT,
                'type' => WalletTransaction::TYPE_TRANSFER_OUT,
                'amount_cents' => $amountCents,
                'balance_after_cents' => $fromNew,
                'batch_id' => $batchId,
                'related_transaction_id' => null,
                'reversal_of_id' => null,
                'description' => $description,
                'initiated_by_user_id' => $initiator->id,
            ]);

            $in = WalletTransaction::query()->create([
                'wallet_id' => $to->id,
                'direction' => WalletTransaction::DIRECTION_CREDIT,
                'type' => WalletTransaction::TYPE_TRANSFER_IN,
                'amount_cents' => $amountCents,
                'balance_after_cents' => $toNew,
                'batch_id' => $batchId,
                'related_transaction_id' => $out->id,
                'reversal_of_id' => null,
                'description' => $description,
                'initiated_by_user_id' => $initiator->id,
            ]);

            $out->update(['related_transaction_id' => $in->id]);

            return [$out, $in];
        });
    }

    public function reverse(WalletTransaction $original, User $initiator, ?string $reason = null): void
    {
        if (! $original->canBeReversedBy($initiator)) {
            abort(403, 'Esta operação não pode ser estornada.');
        }

        DB::transaction(function () use ($original, $initiator, $reason) {
            $tx = WalletTransaction::query()->whereKey($original->id)->lockForUpdate()->firstOrFail();

            if ($tx->reversed_at !== null) {
                throw ValidationException::withMessages([
                    'transaction' => ['Esta operação já foi estornada.'],
                ]);
            }

            if ($tx->type === WalletTransaction::TYPE_DEPOSIT) {
                $this->reverseDepositLocked($tx, $initiator, $reason);

                return;
            }

            if (in_array($tx->type, [WalletTransaction::TYPE_TRANSFER_OUT, WalletTransaction::TYPE_TRANSFER_IN], true)) {
                $this->reverseTransferBatchLocked($tx, $initiator, $reason);

                return;
            }

            throw ValidationException::withMessages([
                'transaction' => ['Tipo de operação não suportado para estorno.'],
            ]);
        });
    }

    private function reverseDepositLocked(WalletTransaction $tx, User $initiator, ?string $reason): void
    {
        $wallet = Wallet::query()->whereKey($tx->wallet_id)->lockForUpdate()->firstOrFail();
        $newBalance = $wallet->balance_cents - $tx->amount_cents;
        $wallet->update(['balance_cents' => $newBalance]);

        $rev = WalletTransaction::query()->create([
            'wallet_id' => $wallet->id,
            'direction' => WalletTransaction::DIRECTION_DEBIT,
            'type' => WalletTransaction::TYPE_REVERSAL,
            'amount_cents' => $tx->amount_cents,
            'balance_after_cents' => $newBalance,
            'batch_id' => null,
            'related_transaction_id' => null,
            'reversal_of_id' => $tx->id,
            'description' => $reason ?? 'Estorno de depósito',
            'initiated_by_user_id' => $initiator->id,
        ]);

        $tx->update([
            'reversed_at' => now(),
            'reversed_by_id' => $rev->id,
        ]);
    }

    private function reverseTransferBatchLocked(WalletTransaction $anyLeg, User $initiator, ?string $reason): void
    {
        $batchId = $anyLeg->batch_id;
        if ($batchId === null) {
            throw ValidationException::withMessages([
                'transaction' => ['Transferência inválida para estorno.'],
            ]);
        }

        $out = WalletTransaction::query()
            ->where('batch_id', $batchId)
            ->where('type', WalletTransaction::TYPE_TRANSFER_OUT)
            ->lockForUpdate()
            ->firstOrFail();

        $in = WalletTransaction::query()
            ->where('batch_id', $batchId)
            ->where('type', WalletTransaction::TYPE_TRANSFER_IN)
            ->lockForUpdate()
            ->firstOrFail();

        if ($out->reversed_at !== null) {
            throw ValidationException::withMessages([
                'transaction' => ['Esta transferência já foi estornada.'],
            ]);
        }

        $senderWallet = Wallet::query()->whereKey($out->wallet_id)->lockForUpdate()->firstOrFail();
        $receiverWallet = Wallet::query()->whereKey($in->wallet_id)->lockForUpdate()->firstOrFail();

        $amount = $out->amount_cents;

        if ($receiverWallet->balance_cents < $amount) {
            throw ValidationException::withMessages([
                'transaction' => ['O destinatário não possui saldo suficiente para estornar esta transferência.'],
            ]);
        }

        $senderNew = $senderWallet->balance_cents + $amount;
        $receiverNew = $receiverWallet->balance_cents - $amount;

        $senderWallet->update(['balance_cents' => $senderNew]);
        $receiverWallet->update(['balance_cents' => $receiverNew]);

        $revOut = WalletTransaction::query()->create([
            'wallet_id' => $senderWallet->id,
            'direction' => WalletTransaction::DIRECTION_CREDIT,
            'type' => WalletTransaction::TYPE_REVERSAL,
            'amount_cents' => $amount,
            'balance_after_cents' => $senderNew,
            'batch_id' => $batchId,
            'related_transaction_id' => null,
            'reversal_of_id' => $out->id,
            'description' => $reason ?? 'Estorno de envio',
            'initiated_by_user_id' => $initiator->id,
        ]);

        $revIn = WalletTransaction::query()->create([
            'wallet_id' => $receiverWallet->id,
            'direction' => WalletTransaction::DIRECTION_DEBIT,
            'type' => WalletTransaction::TYPE_REVERSAL,
            'amount_cents' => $amount,
            'balance_after_cents' => $receiverNew,
            'batch_id' => $batchId,
            'related_transaction_id' => $revOut->id,
            'reversal_of_id' => $in->id,
            'description' => $reason ?? 'Estorno de recebimento',
            'initiated_by_user_id' => $initiator->id,
        ]);

        $revOut->update(['related_transaction_id' => $revIn->id]);

        $out->update([
            'reversed_at' => now(),
            'reversed_by_id' => $revOut->id,
        ]);
        $in->update([
            'reversed_at' => now(),
            'reversed_by_id' => $revIn->id,
        ]);
    }
}
