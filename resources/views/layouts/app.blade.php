<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KedaiKita')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FAF7F2',
                        coffee: '#6F4E37',
                        'coffee-dark': '#4E3626',
                        sage: '#4A7C59',
                        'sage-light': '#E8F2EC',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-stone-800 min-h-screen flex flex-col">
    <nav class="bg-white/95 backdrop-blur border-b border-stone-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 font-bold text-lg text-coffee">
                <span class="w-9 h-9 rounded-xl bg-coffee text-white flex items-center justify-center text-base shadow-sm">K</span>
                <span>KedaiKita</span>
            </a>

            <div class="flex items-center gap-1 sm:gap-2 text-xs sm:text-sm">
                @if(auth()->check() && auth()->user()->role === 'admin' && request()->is('admin*'))
                    <a href="{{ route('admin.antrean.index') }}"
                       class="px-3 py-1.5 rounded-lg font-medium {{ request()->routeIs('admin.antrean.*') ? 'bg-coffee text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Antrean Kasir
                    </a>
                    <a href="{{ route('admin.menus.index') }}"
                       class="px-3 py-1.5 rounded-lg font-medium {{ request()->routeIs('admin.menus.*') ? 'bg-coffee text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Kelola Menu
                    </a>
                    <span class="hidden md:inline text-stone-500 px-2">
                        {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-100 font-medium">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('beranda') }}"
                       class="px-3 py-1.5 rounded-lg font-medium {{ request()->routeIs('beranda') ? 'bg-coffee text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Beranda
                    </a>
                    <a href="{{ route('user.menu.index') }}"
                       class="px-3 py-1.5 rounded-lg font-medium {{ request()->routeIs('user.menu.*') ? 'bg-coffee text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Menu & Pesan
                    </a>
                    <a href="{{ route('user.antrean.status') }}"
                       class="px-3 py-1.5 rounded-lg font-medium {{ request()->routeIs('user.antrean.*') ? 'bg-coffee text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Antrean
                    </a>
                    <a href="{{ route('tentang') }}"
                       class="px-3 py-1.5 rounded-lg font-medium {{ request()->routeIs('tentang') ? 'bg-coffee text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Tentang
                    </a>
                    <a href="{{ route('kontak') }}"
                       class="px-3 py-1.5 rounded-lg font-medium {{ request()->routeIs('kontak') ? 'bg-coffee text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Kontak
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-sage-light border border-sage/30 text-sage text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <p class="font-semibold mb-1">Periksa kembali isian Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-stone-200 bg-white py-5 text-xs text-stone-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2">
            <p>KedaiKita — Sistem Pemesanan Menu & Estimasi Waktu Antrean</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('tentang') }}" class="hover:text-coffee">Tentang Kami</a>
                <a href="{{ route('kontak') }}" class="hover:text-coffee">Kontak & Ulasan</a>
                @auth
                    <a href="{{ route('admin.antrean.index') }}" class="text-stone-400 hover:text-coffee">Dashboard Pengelola</a>
                @else
                    <a href="{{ route('login') }}" class="text-stone-400 hover:text-coffee">Staff</a>
                @endauth
            </div>
        </div>
    </footer>
</body>
</html>