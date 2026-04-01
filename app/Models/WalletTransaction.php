<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class WalletTransaction extends Model
{
    public const DIRECTION_CREDIT = 'credit';

    public const DIRECTION_DEBIT = 'debit';

    public const TYPE_DEPOSIT = 'deposit';

    public const TYPE_TRANSFER_OUT = 'transfer_out';

    public const TYPE_TRANSFER_IN = 'transfer_in';

    public const TYPE_REVERSAL = 'reversal';

    protected $fillable = [
        'uuid',
        'wallet_id',
        'direction',
        'type',
        'amount_cents',
        'balance_after_cents',
        'batch_id',
        'related_transaction_id',
        'reversal_of_id',
        'reversed_at',
        'reversed_by_id',
        'description',
        'initiated_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'reversed_at' => 'datetime',
            'amount_cents' => 'integer',
            'balance_after_cents' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (WalletTransaction $tx): void {
            if ($tx->uuid === null) {
                $tx->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function relatedTransaction(): BelongsTo
    {
        return $this->belongsTo(WalletTransaction::class, 'related_transaction_id');
    }

    public function reversalOf(): BelongsTo
    {
        return $this->belongsTo(WalletTransaction::class, 'reversal_of_id');
    }

    public function initiatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by_user_id');
    }

    public function isReversed(): bool
    {
        return $this->reversed_at !== null;
    }

    public function canBeReversedBy(User $user): bool
    {
        if ($this->isReversed()) {
            return false;
        }

        if ($this->type === self::TYPE_REVERSAL) {
            return false;
        }

        $userWalletId = Wallet::query()->where('user_id', $user->id)->value('id');
        if ($userWalletId === null) {
            return false;
        }

        if ($this->type === self::TYPE_DEPOSIT) {
            return (int) $this->wallet_id === (int) $userWalletId;
        }

        if (in_array($this->type, [self::TYPE_TRANSFER_OUT, self::TYPE_TRANSFER_IN], true)) {
            return in_array((int) $userWalletId, $this->transferParticipantWalletIds(), true);
        }

        return false;
    }

    public function transferParticipantWalletIds(): array
    {
        if ($this->batch_id === null) {
            return [$this->wallet_id];
        }

        return self::query()
            ->where('batch_id', $this->batch_id)
            ->whereIn('type', [self::TYPE_TRANSFER_OUT, self::TYPE_TRANSFER_IN])
            ->pluck('wallet_id')
            ->unique()
            ->values()
            ->all();
    }
}
