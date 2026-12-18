@extends('layouts.app')
@section('title', 'Login Admin — KedaiKita')

@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-8 shadow-sm">
        <div class="mb-6 text-center">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-cream text-coffee border border-stone-200 mb-2">
                Panel Pengelola KedaiKita
            </span>
            <h1 class="text-2xl font-extrabold text-stone-900">Login Admin</h1>
            <p class="text-sm text-stone-500 mt-1">Masuk untuk mengelola antrean kasir dan katalog menu.</p>
        </div>

        @if(session('error'))
            <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-800 font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-800 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-800">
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
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1">Email Admin</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       placeholder="admin@kedaikita.id"
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:outline-none focus:border-coffee">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-stone-700 mb-1">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       placeholder="••••••••"
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:outline-none focus:border-coffee">
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-coffee hover:bg-coffee-dark text-white font-semibold text-sm shadow-sm transition">
                Masuk ke Panel Admin
            </button>
        </form>
    </div>
</div>
@endsection