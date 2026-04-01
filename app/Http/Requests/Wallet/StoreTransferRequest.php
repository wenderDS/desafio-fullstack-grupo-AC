<?php

namespace App\Http\Requests\Wallet;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('amount')) {
            $this->merge([
                'amount' => str_replace(',', '.', trim((string) $this->input('amount'))),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'recipient_email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::exists('users', 'email'),
                Rule::notIn([$this->user()?->email]),
            ],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'recipient_email' => 'destinatário',
            'amount' => 'valor',
            'description' => 'descrição',
        ];
    }
}
