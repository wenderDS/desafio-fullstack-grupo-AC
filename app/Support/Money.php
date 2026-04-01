<?php

namespace App\Support;

final class Money
{
    public static function toCents(float|string $amount): int
    {
        if (is_string($amount)) {
            $amount = str_replace(',', '.', trim($amount));
        }

        return (int) round(((float) $amount) * 100);
    }

    public static function formatCents(int $cents): string
    {
        $value = $cents / 100;

        return number_format($value, 2, ',', '.');
    }
}
