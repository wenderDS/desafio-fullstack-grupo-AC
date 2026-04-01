@extends('guest.layouts.guest')

@section('title', 'Criar conta — ' . config('app.name'))

@section('content')
    <div class="flex min-h-screen flex-col justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2 text-lg font-semibold text-white">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-400 to-teal-600 text-sm font-bold text-slate-950">W</span>
                {{ config('app.name') }}
            </a>
            <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-8 shadow-xl backdrop-blur-sm">
                <h1 class="text-center text-2xl font-bold text-white">Criar conta</h1>
                <p class="mt-2 text-center text-sm text-slate-400">Preencha os dados para começar</p>

                <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-300">Nome</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none ring-emerald-500/50 transition focus:border-emerald-500/50 focus:ring-2">
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300">E-mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none ring-emerald-500/50 transition focus:border-emerald-500/50 focus:ring-2">
                        @error('email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="cpf" class="block text-sm font-medium text-slate-300">CPF</label>
                        <input id="cpf" name="cpf" type="text" value="{{ old('cpf') }}" required autocomplete="off" inputmode="numeric" maxlength="14" placeholder="000.000.000-00"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none ring-emerald-500/50 transition focus:border-emerald-500/50 focus:ring-2">
                        @error('cpf')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="birth_date" class="block text-sm font-medium text-slate-300">Data de nascimento</label>
                        <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" required autocomplete="bday" max="{{ now()->subDay()->format('Y-m-d') }}"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none ring-emerald-500/50 transition focus:border-emerald-500/50 focus:ring-2 [color-scheme:dark]">
                        @error('birth_date')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-300">Senha</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none ring-emerald-500/50 transition focus:border-emerald-500/50 focus:ring-2">
                        @error('password')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-300">Confirmar senha</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none ring-emerald-500/50 transition focus:border-emerald-500/50 focus:ring-2">
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-emerald-500 py-3 font-semibold text-slate-950 transition hover:bg-emerald-400">
                        Cadastrar
                    </button>
                </form>
                <p class="mt-6 text-center text-sm text-slate-400">
                    Já possui uma conta?
                    <a href="{{ route('login') }}" class="font-medium text-emerald-400 hover:text-emerald-300">Entrar</a>
                </p>
            </div>
        </div>
    </div>
@endsection
