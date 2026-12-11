@extends('layouts.appUser')

@section('content')

<!-- KONTEN UTAMA USER MENU -->
<main class="max-w-7xl mx-auto px-6 py-10 flex-1">

    <!-- HEADER SEKSI -->
    <div class="text-center mb-10">
        <span class="text-[10px] font-bold tracking-widest text-brand-terracota uppercase block mb-2">SAJIAN UNTUK
            MOMEN ANDA</span>
        <h1 class="font-serif text-3xl md:text-5xl text-brand-brown font-normal mb-3">Pilih Menu Favorit</h1>
        <p class="text-brand-muted text-xs md:text-sm max-w-lg mx-auto">Temukan paket terbaik sesuai selera, jumlah
            tamu, dan anggaran.</p>
    </div>

    <!-- KALKULATOR BUDGET BANNER -->
    <div class="bg-brand-brown text-white rounded-3xl p-6 md:p-8 mb-10 shadow-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">

            <!-- Judul Kalkulator -->
            <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-white/10 pb-4 lg:pb-0 lg:pr-6">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <h3 class="font-serif text-xl font-bold">Kalkulator Budget</h3>
                    <button type="button" onclick="resetCalculator()"
                        class="px-3 py-1 rounded-xl bg-white/10 hover:bg-white/20 text-[11px] font-semibold text-white transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-rotate-left text-[10px]"></i> Reset
                    </button>
                </div>
                <p class="text-xs text-[#D4B9AC]">Isi budget atau porsi untuk menyaring menu</p>

                <!-- Slider Harga Kiri -->
                <div class="mt-4">
                    <div class="flex justify-between text-[10px] text-[#A88B7D] mb-1 font-semibold">
                        <span>Kisaran Harga per Porsi</span>
                        <span id="range-max-label">Semua Harga</span>
                    </div>
                    <input type="range" id="price-range" min="0" max="100000" step="5000" value="0"
                        oninput="calculateBudgetFromSlider()"
                        class="w-full accent-brand-terracota cursor-pointer h-1.5 bg-white/20 rounded-lg">
                    <div class="flex justify-between text-[9px] text-[#A88B7D] mt-1">
                        <span>Rp0</span>
                        <span>Rp100rb</span>
                    </div>
                </div>
            </div>

            <!-- Form Input Total Budget & Porsi -->
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">

                <!-- Total Budget -->
                <div>
                    <label class="block text-[11px] font-semibold text-[#D4B9AC] mb-1.5">Total budget</label>
                    <div class="relative">
                        <span
                            class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-brand-brown">Rp</span>
                        <input type="number" id="input-budget" min="0" value="0" oninput="calculateBudget()"
                            class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-white text-brand-brown font-bold text-sm focus:outline-none focus:ring-2 focus:ring-brand-terracota">
                    </div>
                </div>

                <!-- Jumlah Porsi -->
                <div>
                    <label class="block text-[11px] font-semibold text-[#D4B9AC] mb-1.5">Jumlah porsi</label>
                    <input type="number" id="input-portion" min="0" value="0" oninput="calculateBudget()"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-white text-brand-brown font-bold text-sm focus:outline-none focus:ring-2 focus:ring-brand-terracota">
                </div>

                <!-- Hasil Maksimal per Porsi -->
                <div class="bg-brand-terracota/90 rounded-2xl p-3 px-4 border border-white/20 text-center sm:text-left">
                    <span class="text-[10px] text-white/80 block">Maksimal / porsi</span>
                    <div id="max-per-portion" class="font-serif text-xl font-bold text-white">Rp0</div>
                </div>

            </div>

        </div>
    </div>

    <!-- FILTER KATEGORI PILL -->
    <div class="flex flex-wrap items-center gap-2 mb-8">
        <button type="button" onclick="filterCategory('all', this)"
            class="filter-btn px-5 py-2 rounded-full bg-brand-brown text-white text-xs font-semibold shadow-sm transition-all">Semua</button>
        <button type="button" onclick="filterCategory('nasi-box', this)"
            class="filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium">Nasi
            Box</button>
        <button type="button" onclick="filterCategory('prasmanan', this)"
            class="filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium">Prasmanan</button>
        <button type="button" onclick="filterCategory('snack-box', this)"
            class="filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium">Snack
            Box</button>
        <button type="button" onclick="filterCategory('dessert', this)"
            class="filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium">Dessert</button>
    </div>

    <!-- SECTION MENU TERSEDIA -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-serif text-2xl md:text-3xl text-brand-brown">Menu Tersedia</h2>
    </div>

    <!-- GRID DAFTAR CARDS MENU DARI DATABASE -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        @forelse($menus as $menu)
        <div data-category="{{ \Illuminate\Support\Str::slug($menu->category) }}" data-price="{{ $menu->price }}"
            class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
            <div>
                <div class="relative h-48">
                    <span
                        class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">
                        {{ $menu->category }}
                    </span>

                    @if($menu->status != 'Tersedia')
                    <span
                        class="absolute top-3 right-3 bg-rose-100 text-rose-700 text-[9px] font-bold px-2 py-0.5 rounded-full z-10">
                        Habis
                    </span>
                    @elseif(!empty($menu->is_favorite))
                    <span
                        class="absolute top-3 right-3 bg-amber-100 text-amber-800 text-[9px] font-bold px-2 py-0.5 rounded-full z-10">
                        Favorit
                    </span>
                    @endif

                    <img src="{{ asset($menu->image ?? 'assets/img/nasibox.jpg') }}" alt="{{ $menu->name }}"
                        class="w-full h-full object-cover">
                </div>
                <div class="p-5 pb-2">
                    <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">{{ $menu->name }}</h3>
                    <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">{{ $menu->description }}</p>
                </div>
            </div>

            <div class="p-5 pt-0">
                <span class="text-[9px] text-brand-muted block mb-3">Minimum {{ $menu->min_portion }} porsi</span>
                <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                    <div>
                        <div class="font-serif text-lg font-bold text-brand-brown">
                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                        </div>
                        <small class="text-[9px] text-brand-muted block">/ porsi</small>
                    </div>

                    @if($menu->status == 'Tersedia')
                    <button type="button" data-menu-id="{{ $menu->id }}" onclick="addToCart(this.dataset.menuId)"
                        class="px-4 py-2 bg-brand-terracota hover:bg-[#a65d39] text-white text-xs font-semibold rounded-xl transition active:scale-95">
                        Tambah ke Keranjang
                    </button>
                    @else
                    <button type="button" disabled
                        class="px-4 py-2 bg-gray-200 text-gray-500 text-xs font-semibold rounded-xl cursor-not-allowed">
                        Stok Habis
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-3xl border border-brand-creamDark p-10 text-center">
            <p class="text-xs text-brand-muted">Belum ada menu yang tersedia saat ini.</p>
        </div>
        @endforelse

    </div>

</main>

<!-- NOTIFIKASI TOAST ALA SHOPEE -->
<div id="cart-toast"
    class="fixed bottom-6 right-6 z-50 bg-brand-brown text-white px-5 py-3.5 rounded-2xl shadow-xl border border-white/10 flex items-center gap-3 transition-all duration-300 opacity-0 translate-y-4 pointer-events-none">
    <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0">
        <i class="fa-solid fa-check"></i>
    </div>
    <div>
        <div class="text-xs font-bold" id="toast-title">Berhasil masuk keranjang!</div>
        <div class="text-[10px] text-[#D4B9AC]" id="toast-subtitle">Menu ditambahkan ke keranjang belanja</div>
    </div>
</div>

<div id="menu-config" data-add-url="{{ url('/user/cart/add') }}"></div>
<script src="{{ asset('assets/js/user-menu.js') }}"></script>
@endsection
