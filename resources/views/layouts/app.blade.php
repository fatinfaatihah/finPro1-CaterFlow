<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CaterFlow</title>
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

<body class="bg-brand-cream font-sans text-brand-dark antialiased">

    <div class="min-h-screen flex">

        <!-- SIDEBAR ADMIN (Fixed Kiri) -->
        <aside class="w-64 bg-brand-brown text-white fixed h-full left-0 top-0 z-30 p-6 flex flex-col justify-between">
            <div>
                <!-- Logo -->
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-white flex items-center gap-3 mb-8">
                    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo CaterFlow"
                        class="h-10 w-10 rounded-full object-cover">
                    <span>CaterFlow</span>
                </a>

                <!-- Profil Admin -->
                <div class="flex items-center gap-3 pb-6 mb-6 border-b border-white/10">
                    <div
                        class="w-10 h-10 rounded-full bg-[#C07047] text-white flex items-center justify-center font-bold text-xs">
                        CF
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-white">CaterFlow Admin</h4>
                        <small class="text-[10px] text-[#A88B7D]">Administrator</small>
                    </div>
                </div>

                @php
                    $unreadInquiriesCount = \App\Models\Inquiry::whereNull('reply')->count();
                @endphp

                <!-- Menu Navigasi -->
                <nav class="space-y-2">
                    <!-- 1. Dashboard -->
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all {{ request()->is('admin/dashboard') ? 'bg-brand-terracota text-white font-semibold shadow-sm' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-house w-5"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- 2. Daftar Pesanan -->
                    <a href="{{ route('admin.orders') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all {{ request()->is('admin/orders*') ? 'bg-brand-terracota text-white font-semibold shadow-sm' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-inbox w-5"></i>
                        <span>Daftar Pesanan</span>
                    </a>

                    <!-- 3. Kalender -->
                    <a href="{{ route('admin.calender') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all {{ request()->is('admin/calender') ? 'bg-brand-terracota text-white font-semibold shadow-sm' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-regular fa-calendar w-5"></i>
                        <span>Kalender</span>
                    </a>

                    <!-- 4. Pencatatan Kas -->
                    <a href="{{ route('admin.cashflow') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all {{ request()->is('admin/cashflow') ? 'bg-brand-terracota text-white font-semibold shadow-sm' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-file-invoice-dollar w-5"></i>
                        <span>Pencatatan Kas</span>
                    </a>

                    <!-- 5. Pertanyaan Masuk -->
                    <a href="{{ route('admin.inquiries') }}"
                        class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all {{ request()->is('admin/inquiries*') ? 'bg-brand-terracota text-white font-semibold shadow-sm' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa-regular fa-envelope w-5"></i>
                            <span>Pertanyaan Masuk</span>
                        </span>

                        @if($unreadInquiriesCount > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-500 text-white shadow-xs">
                                {{ $unreadInquiriesCount }}
                            </span>
                        @endif
                    </a>

                    <!-- 6. Kelola Menu -->
                    <a href="{{ route('admin.menu') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all {{ request()->is('admin/menu*') ? 'bg-brand-terracota text-white font-semibold shadow-sm' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-bars w-5"></i>
                        <span>Kelola Menu</span>
                    </a>

                    <!-- 7. Metode Pembayaran -->
                    <a href="{{ route('admin.rekening') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all {{ request()->is('admin/rekening*') ? 'bg-brand-terracota text-white font-semibold shadow-sm' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-building-columns w-5"></i>
                        <span>Metode Pembayaran</span>
                    </a>
                </nav>
            </div>

            <!-- Logout Bottom -->
            <form class="pt-4 border-t border-white/10" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-[#E6AA8E] hover:bg-white/10 hover:text-white font-medium text-xs transition-all">
                    <i class="fa-solid fa-right-from-bracket w-4"></i> Keluar
                </button>
            </form>
        </aside>

        @yield('content')
    </div>
</body>

</html>