@extends('layouts.app')
@section('title', 'Daftar Akun — KedaiKita')

@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
        {{-- Header Card --}}
        <div class="px-6 sm:px-8 pt-7 pb-6 bg-cream/40 border-b border-stone-100 text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-cream text-coffee border border-stone-200 mb-2.5">
                Akun Pelanggan KedaiKita
            </span>
            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight">Buat Akun Pelanggan</h1>
            <p class="text-sm text-stone-500 mt-1">Daftar untuk mulai memesan dan memantau antrean.</p>
        </div>

        <div class="p-6 sm:p-8 space-y-4">
            @if(session('error'))
                <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-800 font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-800">
                    <p class="font-semibold mb-1">Periksa kembali data pendaftaran:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           autocomplete="name"
                           placeholder="Contoh: Nadia Putri"
                           class="w-full rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input type="password"
                                   name="password"
                                   id="password"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Min. 6 karakter"
                                   class="w-full rounded-xl border border-stone-300 bg-white pl-3.5 pr-12 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                            <button type="button"
                                    data-toggle-target="password"
                                    class="toggle-pw-btn absolute inset-y-0 right-2 my-auto px-2 py-1 rounded-lg text-[11px] font-semibold text-stone-500 hover:text-coffee hover:bg-cream/60 transition cursor-pointer">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                            Konfirmasi Sandi
                        </label>
                        <div class="relative">
                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Ulangi sandi"
                                   class="w-full rounded-xl border border-stone-300 bg-white pl-3.5 pr-12 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                            <button type="button"
                                    data-toggle-target="password_confirmation"
                                    class="toggle-pw-btn absolute inset-y-0 right-2 my-auto px-2 py-1 rounded-lg text-[11px] font-semibold text-stone-500 hover:text-coffee hover:bg-cream/60 transition cursor-pointer">
                                Lihat
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-coffee hover:bg-coffee-dark text-white font-semibold text-sm shadow-xs transition cursor-pointer">
                        Daftar & Masuk
                    </button>
                </div>
            </form>
        </div>

        <div class="px-6 sm:px-8 py-4 bg-stone-50 border-t border-stone-100 text-center text-xs sm:text-sm text-stone-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-coffee hover:underline">Masuk</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.toggle-pw-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.toggleTarget);
                if (!input) return;
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                btn.textContent = isHidden ? 'Sembunyi' : 'Lihat';
            });
        });
    });
</script>
@endsection
