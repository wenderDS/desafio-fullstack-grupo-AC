@extends('app.layouts.app')

@section('title', 'Carteira — ' . config('app.name'))

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/80 to-slate-900/40 p-8 shadow-xl sm:p-10">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-white sm:text-3xl">Carteira</h1>
                    <p class="mt-2 text-slate-400">Saldo atual</p>
                    <p class="mt-1 text-3xl font-semibold tabular-nums text-emerald-400">
                        R$ {{ \App\Support\Money::formatCents($wallet->balance_cents) }}
                    </p>
                </div>
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-emerald-400 hover:text-emerald-300">← Voltar ao painel</a>
            </div>

            <div class="mt-10 grid gap-8 lg:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-slate-950/50 p-6">
                    <h2 class="text-lg font-semibold text-white">Depositar</h2>
                    <p class="mt-1 text-sm text-slate-400">O valor é somado ao saldo (incluindo se estiver negativo).</p>
                    <form method="POST" action="{{ route('wallet.deposit') }}" class="mt-4 space-y-4">
                        @csrf
                        <div class="mb-4">
                            <label for="deposit_amount" class="block text-sm font-medium text-slate-300">Valor (R$)</label>
                            <input id="deposit_amount" name="amount" type="text" inputmode="decimal" value="{{ old('amount') }}" required
                                class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/30"
                                placeholder="0,00">
                            @error('amount')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="deposit_description" class="block text-sm font-medium text-slate-300">Descrição (opcional)</label>
                            <input id="deposit_description" name="description" type="text" value="{{ old('description') }}"
                                class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/30">
                            @error('description')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-emerald-500 py-2.5 font-semibold text-slate-950 transition hover:bg-emerald-400">
                            Confirmar depósito
                        </button>
                    </form>
                </div>

                <div class="rounded-xl border border-white/10 bg-slate-950/50 p-6">
                    <h2 class="text-lg font-semibold text-white">Enviar (transferir)</h2>
                    <p class="mt-1 text-sm text-slate-400">Envia para outro usuário cadastrado pelo e-mail. Exige saldo suficiente.</p>
                    <form method="POST" action="{{ route('wallet.transfer') }}" class="mt-4 space-y-4">
                        @csrf
                        <div class="mb-4">
                            <label for="recipient_email" class="block text-sm font-medium text-slate-300">E-mail do destinatário</label>
                            <input id="recipient_email" name="recipient_email" type="email" value="{{ old('recipient_email') }}" required autocomplete="off"
                                class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/30">
                            @error('recipient_email')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="transfer_amount" class="block text-sm font-medium text-slate-300">Valor (R$)</label>
                            <input id="transfer_amount" name="amount" type="text" inputmode="decimal" value="{{ old('amount') }}" required
                                class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/30"
                                placeholder="0,00">
                            @error('amount')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="transfer_description" class="block text-sm font-medium text-slate-300">Descrição (opcional)</label>
                            <input id="transfer_description" name="description" type="text" value="{{ old('description') }}"
                                class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/30">
                            @error('description')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-emerald-500 py-2.5 font-semibold text-slate-950 transition hover:bg-emerald-400">
                            Enviar
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-10">
                <h2 class="text-lg font-semibold text-white">Extrato recente</h2>
                <p class="mt-1 text-sm text-slate-400">Recebimentos aparecem como crédito; envios como débito. Operações podem ser estornadas quando permitido.</p>

                <div class="mt-4 overflow-x-auto rounded-xl border border-white/10">
                    <table class="min-w-full divide-y divide-white/10 text-left text-sm w-full">
                        <thead class="bg-slate-900/80">
                            <tr>
                                <th class="px-4 py-3 font-medium text-slate-300">Data</th>
                                <th class="px-4 py-3 font-medium text-slate-300">Tipo</th>
                                <th class="px-4 py-3 font-medium text-slate-300">Valor</th>
                                <th class="px-4 py-3 font-medium text-slate-300">Saldo após</th>
                                <th class="px-4 py-3 font-medium text-slate-300">Descrição</th>
                                <th class="px-4 py-3 font-medium text-slate-300"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse ($transactions as $tx)
                                @php
                                    $typeLabel = match ($tx->type) {
                                        \App\Models\WalletTransaction::TYPE_DEPOSIT => 'Depósito',
                                        \App\Models\WalletTransaction::TYPE_TRANSFER_OUT => 'Envio',
                                        \App\Models\WalletTransaction::TYPE_TRANSFER_IN => 'Recebimento',
                                        \App\Models\WalletTransaction::TYPE_REVERSAL => 'Estorno',
                                        default => $tx->type,
                                    };
                                    $sign = $tx->direction === \App\Models\WalletTransaction::DIRECTION_CREDIT ? '+' : '−';
                                    $amountClass = $tx->direction === \App\Models\WalletTransaction::DIRECTION_CREDIT ? 'text-emerald-400' : 'text-rose-300';
                                @endphp
                                <tr class="bg-slate-950/30">
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-400">{{ $tx->created_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-slate-200">{{ $typeLabel }}{{ $tx->isReversed() ? ' (cancelada)' : '' }}</td>
                                    <td class="px-4 py-3 font-medium tabular-nums {{ $amountClass }}">{{ $sign }} R$ {{ \App\Support\Money::formatCents($tx->amount_cents) }}</td>
                                    <td class="px-4 py-3 tabular-nums text-slate-300">R$ {{ \App\Support\Money::formatCents($tx->balance_after_cents) }}</td>
                                    <td class="max-w-xs truncate px-4 py-3 text-slate-400">{{ $tx->description ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        @if ($tx->canBeReversedBy(auth()->user()))
                                            <form method="POST" action="{{ route('wallet.transactions.reverse', $tx) }}" class="inline" onsubmit="return confirm('Estornar esta operação?');">
                                                @csrf
                                                <input type="hidden" name="reason" value="Solicitação do usuário">
                                                <button type="submit" class="text-xs font-medium text-amber-400 hover:text-amber-300">Estornar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">Nenhuma movimentação ainda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
