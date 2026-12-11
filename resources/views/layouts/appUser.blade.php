<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Beranda Menu - CaterFlow</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Palette CaterFlow -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            brown: '#3A1C0E',
                            dark: '#2D1A10',
                            terracota: '#C07047',
                            cream: '#FAF4EE',
                            creamDark: '#E8D9CD',
                            muted: '#7A6558'
                        }
                    }
                }
            }
        }

    </script>
</head>

<body class="bg-brand-cream font-sans text-brand-dark antialiased min-h-screen flex flex-col justify-between">

    <!-- NAVBAR USER -->
    <header class="bg-white border-b border-brand-creamDark sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('landing') }}" class="text-2xl font-bold text-brand-brown flex items-center gap-3">
                <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo CaterFlow"
                    class="h-20 w-15 rounded-full object-cover">
                <span>CaterFlow</span>
            </a>

            <!-- Navigasi Tengah -->
            @php
            $isOrdersPage = request()->routeIs('user.orders*') || request()->is('user/orders*');
            @endphp
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold">
                <a href="{{ route('user.dashboard') }}"
                    class="pb-1 transition-colors {{ !$isOrdersPage ? 'text-brand-brown border-b-2 border-brand-brown' : 'text-brand-muted hover:text-brand-brown' }}">
                    Beranda Menu
                </a>
                <a href="{{ route('user.orders') }}"
                    class="pb-1 transition-colors {{ $isOrdersPage ? 'text-brand-brown border-b-2 border-brand-brown' : 'text-brand-muted hover:text-brand-brown' }}">
                    Riwayat Pesanan
                </a>
            </nav>

            <!-- Aksi Kanan -->
            <div class="flex items-center gap-4">
                <a href="{{ route('landing') }}"
                    class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 border border-brand-creamDark rounded-lg text-xs font-semibold text-brand-brown hover:bg-brand-cream transition-colors">
                    <i class="fa-solid fa-house text-[11px]"></i> Halaman Utama
                </a>

                <!-- Cart Icon -->
                @php
                $cartCount = auth()->check()
                ? \App\Models\KeranjangUser::where('user_id', auth()->id())->count()
                : count(session('cart', []));
                @endphp
                <a href="{{ route('cart.index') }}"
                    class="w-9 h-9 rounded-full bg-brand-cream border border-brand-creamDark flex items-center justify-center text-brand-brown hover:bg-brand-creamDark transition-colors relative">
                    <i class="fa-solid fa-cart-shopping text-xs"></i>
                    <span id="cart-badge"
                        class="w-4 h-4 bg-brand-terracota text-white text-[9px] font-bold rounded-full absolute -top-1 -right-1 flex items-center justify-center">{{ $cartCount }}</span>
                </a>

                <!-- Profile Avatar -->
                @php
                $namaUser = auth()->user()->name ?? 'User';
                $kata = explode(' ', trim($namaUser));
                $inisial = count($kata) >= 2
                ? strtoupper(substr($kata[0], 0, 1) . substr($kata[1], 0, 1))
                : strtoupper(substr($namaUser, 0, 1));
                @endphp
                <div title="{{ $namaUser }}"
                    class="w-9 h-9 rounded-full bg-brand-brown text-white flex items-center justify-center font-bold text-xs shrink-0">
                    {{ $inisial }}
                </div>

                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="w-9 h-9 rounded-lg border border-brand-creamDark flex items-center justify-center text-brand-muted hover:bg-rose-50 hover:text-rose-600 transition-colors"
                        title="Keluar">
                        <i class="fa-solid fa-right-from-bracket text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    @yield('content')

    <!-- FOOTER -->
    <footer class="bg-brand-brown text-white py-8 border-t border-white/10">
        <div
            class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-[#D4B9AC]">
            <div class="flex items-center gap-2">
                <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo CaterFlow"
                    class="h-8 w-6 rounded-full object-cover">
                <span class="font-bold text-white">CaterFlow</span> © 2026. All rights reserved.
            </div>
            <div class="flex gap-6">
                <a href="{{ route('landing') }}" class="hover:text-white transition-colors">Beranda</a>
                <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-white transition-colors">Bantuan</a>
            </div>
        </div>
    </footer>
</body>

</html>
