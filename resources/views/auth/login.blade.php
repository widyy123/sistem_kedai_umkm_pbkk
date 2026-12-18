@extends('layouts.app')
@section('title', 'Login Admin — KedaiKita')

@section('content')
<div class="max-w-md mx-auto mt-6 space-y-4">
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
        {{-- Header Card --}}
        <div class="px-6 sm:px-8 pt-7 pb-6 bg-cream/40 border-b border-stone-100 text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-cream text-coffee border border-stone-200 mb-2.5">
                Panel Pengelola KedaiKita
            </span>
            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight">Login Admin</h1>
            <p class="text-sm text-stone-500 mt-1">Masuk untuk mengelola antrean kasir dan katalog menu.</p>
        </div>

        <div class="p-6 sm:p-8 space-y-4">
            @if(session('error'))
                <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-800 font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-800 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-800">
                    <p class="font-semibold mb-1">Periksa kembali kredensial Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                        Email Admin
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="email"
                           placeholder="admin@kedaikita.id"
                           class="w-full rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full rounded-xl border border-stone-300 bg-white pl-4 pr-16 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                        <button type="button"
                                id="togglePasswordBtn"
                                class="absolute inset-y-0 right-2.5 my-auto px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-500 hover:text-coffee hover:bg-cream/60 transition cursor-pointer">
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-coffee hover:bg-coffee-dark text-white font-semibold text-sm shadow-xs transition cursor-pointer">
                        Masuk ke Panel Admin
                    </button>
                </div>
            </form>
        </div>

        <div class="px-6 sm:px-8 py-3.5 bg-stone-50 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
            <span>Akses terbatas staf & kasir</span>
            <a href="{{ route('user.menu.index') }}" class="font-semibold text-coffee hover:underline">
                Kembali ke Menu
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('togglePasswordBtn');
        const input = document.getElementById('password');
        if (!btn || !input) return;

        btn.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
        });
    });
</script>
@endsection
