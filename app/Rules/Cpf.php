<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Cpf implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $digits = is_string($value) || is_numeric($value)
            ? preg_replace('/\D/', '', (string) $value)
            : '';

        if (!self::isValid($digits)) {
            $fail('Informe um CPF válido.');
        }
    }

    public static function isValid(string $digits): bool
    {
        if (strlen($digits) !== 11) {
            return false;
        }

        if (preg_match('/^(\d)\1{10}$/', $digits)) {
            return false;
        }

        for ($j = 0; $j < 2; $j++) {
            $sum = 0;
            for ($i = 0; $i < 9 + $j; $i++) {
                $sum += (int) $digits[$i] * ((10 + $j) - $i);
            }
            $remainder = $sum % 11;
            $digit = $remainder < 2 ? 0 : 11 - $remainder;
            if ((int) $digits[9 + $j] !== $digit) {
                return false;
            }
        }

        return true;
    }

    /** Gera um CPF válido (útil em factories e testes). */
    public static function randomValid(): string
    {
        do {
            $base = '';
            for ($i = 0; $i < 9; $i++) {
                $base .= (string) random_int(0, 9);
            }
        } while (preg_match('/^(\d)\1{8}$/', $base));

        for ($j = 0; $j < 2; $j++) {
            $sum = 0;
            for ($i = 0; $i < 9 + $j; $i++) {
                $sum += (int) $base[$i] * ((10 + $j) - $i);
            }
            $remainder = $sum % 11;
            $digit = $remainder < 2 ? 0 : 11 - $remainder;
            $base .= (string) $digit;
        }

        return $base;
    }
}
