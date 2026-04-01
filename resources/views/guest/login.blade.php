@extends('guest.layouts.guest')

@section('title', 'Entrar — ' . config('app.name'))

@section('content')
    <div class="flex min-h-screen flex-col justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2 text-lg font-semibold text-white">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-400 to-teal-600 text-sm font-bold text-slate-950">W</span>
                {{ config('app.name') }}
            </a>
            <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-8 shadow-xl backdrop-blur-sm">
                <h1 class="text-center text-2xl font-bold text-white">Entrar</h1>
                <p class="mt-2 text-center text-sm text-slate-400">Acesse sua conta</p>

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300">E-mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white placeholder-slate-500 outline-none ring-emerald-500/50 transition focus:border-emerald-500/50 focus:ring-2">
                        @error('email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-300">Senha</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 text-white outline-none ring-emerald-500/50 transition focus:border-emerald-500/50 focus:ring-2">
                        @error('password')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="remember" name="remember" type="checkbox" class="size-4 rounded border-white/20 bg-slate-950 text-emerald-500 focus:ring-emerald-500/50">
                        <label for="remember" class="text-sm text-slate-400">Manter conectado</label>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-emerald-500 py-3 font-semibold text-slate-950 transition hover:bg-emerald-400">
                        Entrar
                    </button>
                </form>
                <p class="mt-6 text-center text-sm text-slate-400">
                    Não tem uma conta?
                    <a href="{{ route('register') }}" class="font-medium text-emerald-400 hover:text-emerald-300">Cadastre-se</a>
                </p>
            </div>
        </div>
    </div>
@endsection
