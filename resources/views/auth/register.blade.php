@extends('layouts.app')
@section('title', 'Daftar Akun — KedaiKita')

@section('content')
<div class="max-w-md mx-auto mt-6 bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm">
    <div class="text-center mb-6">
        <h1 class="text-xl font-bold text-stone-900">Buat Akun Pelanggan</h1>
        <p class="text-sm text-stone-500 mt-1">Daftar untuk mulai memesan dan memantau antrean</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                   class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-stone-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-stone-700 mb-1">Kata Sandi (min. 6 karakter)</label>
            <input type="password" name="password" id="password" required
                   class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-stone-700 mb-1">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                   class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
        </div>

        <button type="submit" class="w-full py-2.5 rounded-xl bg-coffee hover:bg-coffee-dark text-white font-semibold text-sm transition">
            Daftar & Masuk
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-stone-100 text-center text-sm text-stone-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-coffee hover:underline">Masuk</a>
    </div>
</div>
@endsection