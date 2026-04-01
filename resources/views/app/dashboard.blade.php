@extends('app.layouts.app')

@section('title', 'Painel — ' . config('app.name'))

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/80 to-slate-900/40 p-8 shadow-xl sm:p-10">
            <h1 class="text-2xl font-bold text-white sm:text-3xl">Painel</h1>
            <p class="mt-2 text-slate-400">
                Você está autenticado como <span class="font-medium text-emerald-400">{{ auth()->user()->email }}</span>.
            </p>
            @php($w = auth()->user()->wallet)
            @if ($w)
                <div class="mt-8 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-6">
                    <p class="text-sm text-slate-300">Saldo na carteira</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums text-emerald-400">R$ {{ \App\Support\Money::formatCents($w->balance_cents) }}</p>
                    <a href="{{ route('wallet.index') }}" class="mt-4 inline-flex rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400">
                        Abrir carteira
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
