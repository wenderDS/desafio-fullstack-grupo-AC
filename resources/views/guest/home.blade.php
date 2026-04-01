@extends('guest.layouts.guest')

@section('title', config('app.name') . ' — Início')

@section('content')
    <div class="relative min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(16,185,129,0.25),transparent)]"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_80%_60%,rgba(59,130,246,0.12),transparent)]"></div>

        <header class="relative z-10 border-b border-white/5 bg-slate-950/80 backdrop-blur-md">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold tracking-tight text-white">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-400 to-teal-600 text-sm font-bold text-slate-950 shadow-lg shadow-emerald-500/20">W</span>
                    {{ config('app.name') }}
                </a>
                <nav class="flex items-center gap-3 text-sm">
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-slate-300 transition hover:bg-white/5 hover:text-white">Entrar</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-emerald-500 px-4 py-2 font-medium text-slate-950 shadow-lg shadow-emerald-500/25 transition hover:bg-emerald-400">Criar conta</a>
                </nav>
            </div>
        </header>

        <main class="relative z-10 mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <div class="mx-auto max-w-3xl text-center">
                <p class="mb-4 inline-flex rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-300">Carteira digital simples</p>
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Seu dinheiro, <span class="bg-gradient-to-r from-emerald-300 to-teal-400 bg-clip-text text-transparent">organizado</span>
                </h1>
                <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-slate-400">
                    {{ config('app.name') }} ajuda você a gerenciar saldos e movimentos em um só lugar. Crie uma conta gratuita e comece em minutos.
                </p>
                <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-8 py-3.5 text-base font-semibold text-slate-950 shadow-xl shadow-emerald-500/20 transition hover:bg-emerald-400">
                        Começar agora
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-8 py-3.5 text-base font-medium text-white transition hover:bg-white/10">
                        Já tenho conta
                    </a>
                </div>
            </div>

            <div class="mx-auto mt-24 grid max-w-4xl gap-6 sm:grid-cols-3">
                <div class="rounded-2xl border border-white/5 bg-white/[0.02] p-6 text-left">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-500/15 text-blue-400">1</div>
                    <h2 class="font-semibold text-white">Cadastro rápido</h2>
                    <p class="mt-2 text-sm text-slate-400">Cadastro com e-mail e senha segura.</p>
                </div>
                <div class="rounded-2xl border border-white/5 bg-white/[0.02] p-6 text-left">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-400">2</div>
                    <h2 class="font-semibold text-white">Área privada</h2>
                    <p class="mt-2 text-sm text-slate-400">Acesso ao painel só após autenticação.</p>
                </div>
                <div class="rounded-2xl border border-white/5 bg-white/[0.02] p-6 text-left">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-violet-500/15 text-violet-400">3</div>
                    <h2 class="font-semibold text-white">Pronto para evoluir</h2>
                    <p class="mt-2 text-sm text-slate-400">Base limpa para novas funcionalidades.</p>
                </div>
            </div>
        </main>

        <footer class="relative z-10 border-t border-white/5 py-8 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </footer>
    </div>
@endsection
