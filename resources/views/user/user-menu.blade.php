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
                    <h3 class="font-serif text-xl font-bold mb-1">Kalkulator Budget</h3>
                    <p class="text-xs text-[#D4B9AC]">Otomatis menyaring menu yang sesuai</p>

                    <!-- Slider Harga Kiri -->
                    <div class="mt-4">
                        <div class="flex justify-between text-[10px] text-[#A88B7D] mb-1 font-semibold">
                            <span>Kisaran Harga per Porsi</span>
                            <span id="range-max-label">Maks. Rp60.000</span>
                        </div>
                        <input type="range" id="price-range" min="15000" max="100000" step="5000" value="60000"
                            oninput="calculateBudgetFromSlider()"
                            class="w-full accent-brand-terracota cursor-pointer h-1.5 bg-white/20 rounded-lg">
                        <div class="flex justify-between text-[9px] text-[#A88B7D] mt-1">
                            <span>Rp15rb</span>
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
                            <input type="number" id="input-budget" value="3000000" oninput="calculateBudget()"
                                class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-white text-brand-brown font-bold text-sm focus:outline-none focus:ring-2 focus:ring-brand-terracota">
                        </div>
                    </div>

                    <!-- Jumlah Porsi -->
                    <div>
                        <label class="block text-[11px] font-semibold text-[#D4B9AC] mb-1.5">Jumlah porsi</label>
                        <input type="number" id="input-portion" value="80" oninput="calculateBudget()"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white text-brand-brown font-bold text-sm focus:outline-none focus:ring-2 focus:ring-brand-terracota">
                    </div>

                    <!-- Hasil Maksimal per Porsi -->
                    <div
                        class="bg-brand-terracota/90 rounded-2xl p-3 px-4 border border-white/20 text-center sm:text-left">
                        <span class="text-[10px] text-white/80 block">Maksimal / porsi</span>
                        <div id="max-per-portion" class="font-serif text-xl font-bold text-white">Rp37.500</div>
                    </div>

                </div>

            </div>
        </div>

        <!-- FILTER KATEGORI PILL -->
        <div class="flex flex-wrap items-center gap-2 mb-8">
            <button onclick="filterCategory('all', this)"
                class="filter-btn px-5 py-2 rounded-full bg-brand-brown text-white text-xs font-semibold shadow-sm transition-all">Semua</button>
            <button onclick="filterCategory('nasi-box', this)"
                class="filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium">Nasi
                Box</button>
            <button onclick="filterCategory('prasmanan', this)"
                class="filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium">Prasmanan</button>
            <button onclick="filterCategory('snack-box', this)"
                class="filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium">Snack
                Box</button>
            <button onclick="filterCategory('dessert', this)"
                class="filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium">Dessert</button>
        </div>

        <!-- SECTION MENU TERSEDIA -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-serif text-2xl md:text-3xl text-brand-brown">Menu Tersedia</h2>
        </div>

        <!-- GRID DAFTAR CARDS MENU -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

            <!-- 1. Nasi Box Nusantara -->
            <div data-category="nasi-box" data-price="35000"
                class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
                <div>
                    <div class="relative h-48">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">Nasi
                            Box</span>
                        <span
                            class="absolute top-3 right-3 bg-amber-100 text-amber-800 text-[9px] font-bold px-2 py-0.5 rounded-full z-10">Favorit</span>
                        <img src="{{ asset ('assets/img/nasibox.jpg') }}" alt="Nasi Box Ayam"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 pb-2">
                        <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">Nasi Box Ayam</h3>
                        <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">Nasi, ayam bakar, tempe tahu, lalapan
                            dan sambal khas.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <span class="text-[9px] text-brand-muted block mb-3">Minimum 20 porsi</span>
                    <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                        <div>
                            <div class="font-serif text-lg font-bold text-brand-brown">Rp25.000</div>
                            <small class="text-[9px] text-brand-muted block">/ porsi</small>
                        </div>
                        <a href="user-checkout.html"
                            class="px-3 py-2 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. Morning Snack Box -->
            <div data-category="snack-box" data-price="22000"
                class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
                <div>
                    <div class="relative h-48">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">Snack
                            Box</span>
                        <span
                            class="absolute top-3 right-3 bg-amber-100 text-amber-800 text-[9px] font-bold px-2 py-0.5 rounded-full z-10">Favorit</span>
                        <img src="{{ asset('assets/img/snackpagi.jpg') }}" alt="Snack Box Morning"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 pb-2">
                        <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">Morning Snack Box</h3>
                        <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">Tiga kudapan manis-gurih yang
                            menggugah selera.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <span class="text-[9px] text-brand-muted block mb-3">Minimum 25 porsi</span>
                    <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                        <div>
                            <div class="font-serif text-lg font-bold text-brand-brown">Rp10.000</div>
                            <small class="text-[9px] text-brand-muted block">/ porsi</small>
                        </div>
                        <a href="user-checkout.html"
                            class="px-3 py-2 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. Nasi Box Rendang -->
            <div data-category="nasi-box" data-price="28000"
                class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
                <div>
                    <div class="relative h-48">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">Nasi
                            Box</span>
                        <img src="{{ asset('assets/img/rendang.jpg') }}" alt="Nasi Box Rendang"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 pb-2">
                        <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">Nasi Box Rendang</h3>
                        <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">Nasi, rendang daging, tempe tahu,
                            lalapan dan sambal khas.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <span class="text-[9px] text-brand-muted block mb-3">Minimum 20 porsi</span>
                    <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                        <div>
                            <div class="font-serif text-lg font-bold text-brand-brown">Rp35.000</div>
                            <small class="text-[9px] text-brand-muted block">/ porsi</small>
                        </div>
                        <a href="user-checkout.html"
                            class="px-3 py-2 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

            <!-- 4. Dessert Box Cokelat -->
            <div data-category="dessert" data-price="26000"
                class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
                <div>
                    <div class="relative h-48">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">Dessert</span>
                        <img src="{{ asset('assets/img/dessertcoklat.jpg') }}" alt="Dessert Box Cokelat"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 pb-2">
                        <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">Dessert Box Cokelat</h3>
                        <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">Lapisan cake cokelat lembut dan
                            ganache premium.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <span class="text-[9px] text-brand-muted block mb-3">Minimum 15 porsi</span>
                    <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                        <div>
                            <div class="font-serif text-lg font-bold text-brand-brown">Rp20.000</div>
                            <small class="text-[9px] text-brand-muted block">/ porsi</small>
                        </div>
                        <a href="user-checkout.html"
                            class="px-3 py-2 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

            <!-- 5. Prasmanan Saji Keluarga -->
            <div data-category="prasmanan" data-price="45000"
                class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
                <div>
                    <div class="relative h-48">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">Prasmanan</span>
                        <img src="{{ asset('assets/img/prasmanankeluarga.jpg') }}" alt="Prasmanan Saji Keluarga"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 pb-2">
                        <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">Prasmanan Saji Keluarga</h3>
                        <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">Paket lengkap 5 jenis lauk, sop, es
                            buah, dan nasi putih.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <span class="text-[9px] text-brand-muted block mb-3">Minimum 50 porsi</span>
                    <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                        <div>
                            <div class="font-serif text-lg font-bold text-brand-brown">Rp45.000</div>
                            <small class="text-[9px] text-brand-muted block">/ porsi</small>
                        </div>
                        <a href="user-checkout.html"
                            class="px-3 py-2 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

            <!-- 6. Afternoon Snack Box -->
            <div data-category="snack-box" data-price="18000"
                class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
                <div>
                    <div class="relative h-48">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">Snack
                            Box</span>
                        <img src="{{ asset('assets/img/snacksore.jpg') }}" alt="Snack Box Sore Hari"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 pb-2">
                        <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">Afternoon Snack Box</h3>
                        <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">Roti manis, risoles mayo, pudding,
                            dan teh kemasan dingin.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <span class="text-[9px] text-brand-muted block mb-3">Minimum 30 porsi</span>
                    <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                        <div>
                            <div class="font-serif text-lg font-bold text-brand-brown">Rp15.000</div>
                            <small class="text-[9px] text-brand-muted block">/ porsi</small>
                        </div>
                        <a href="user-checkout.html"
                            class="px-3 py-2 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

            <!-- 7. Prasmanan Corporate -->
            <div data-category="prasmanan" data-price="52000"
                class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
                <div>
                    <div class="relative h-48">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">Prasmanan</span>
                        <img src="{{ asset('assets/img/prasmanancorporate.jpg') }}" alt="Prasmanan Corporate"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 pb-2">
                        <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">Prasmanan Corporate</h3>
                        <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">Daging sapi lada hitam, ayam mentega,
                            dan seafood pilihan.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <span class="text-[9px] text-brand-muted block mb-3">Minimum 75 porsi</span>
                    <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                        <div>
                            <div class="font-serif text-lg font-bold text-brand-brown">Rp52.000</div>
                            <small class="text-[9px] text-brand-muted block">/ porsi</small>
                        </div>
                        <a href="user-checkout.html"
                            class="px-3 py-2 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

            <!-- 8. Fruit Pudding Delight -->
            <div data-category="dessert" data-price="20000"
                class="menu-card bg-white rounded-3xl overflow-hidden border border-brand-creamDark shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col justify-between">
                <div>
                    <div class="relative h-48">
                        <span
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-brand-brown text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm z-10">Dessert</span>
                        <img src="{{ asset('assets/img/dessertpudding.jpg') }}" alt="Fruit Pudding Delight"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 pb-2">
                        <h3 class="font-serif text-lg font-bold text-brand-brown mb-1">Fruit Pudding Delight</h3>
                        <p class="text-xs text-brand-muted mb-3 h-10 line-clamp-2">Puding sutra dengan topping buah
                            segar dan fla vanilla.</p>
                    </div>
                </div>
                <div class="p-5 pt-0">
                    <span class="text-[9px] text-brand-muted block mb-3">Minimum 20 porsi</span>
                    <div class="flex items-center justify-between border-t border-brand-cream/60 pt-3">
                        <div>
                            <div class="font-serif text-lg font-bold text-brand-brown">Rp20.000</div>
                            <small class="text-[9px] text-brand-muted block">/ porsi</small>
                        </div>
                        <a href="user-checkout.html"
                            class="px-3 py-2 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <!-- SCRIPT JAVASCRIPT SYSTEM (FILTER + KALKULATOR BUDGET) -->
    <script>
        let activeCategory = 'all';

        // 1. Fungsi Filter Kategori
        function filterCategory(category, element) {
            activeCategory = category;
            const cards = document.querySelectorAll('.menu-card');
            const buttons = document.querySelectorAll('.filter-btn');

            // Reset gaya tombol filter
            buttons.forEach(btn => {
                btn.className =
                    "filter-btn px-5 py-2 rounded-full bg-white border border-brand-creamDark text-brand-dark hover:bg-brand-cream transition-all text-xs font-medium";
            });

            // Set gaya aktif tombol yang diklik
            element.className =
                "filter-btn px-5 py-2 rounded-full bg-brand-brown text-white text-xs font-semibold shadow-sm transition-all";

            // Saring card menu
            let visibleCount = 0;
            cards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                if (category === 'all' || cardCategory === category) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            // Update info jumlah menu yang muncul
            document.getElementById('menu-counter').innerText = `${visibleCount} menu ditampilkan`;
        }

        // 2. Fungsi Hitung Budget
        function calculateBudget() {
            const budget = parseFloat(document.getElementById('input-budget').value) || 0;
            const portion = parseFloat(document.getElementById('input-portion').value) || 1;

            const maxPerPortion = Math.floor(budget / portion);

            document.getElementById('max-per-portion').innerText = 'Rp' + maxPerPortion.toLocaleString('id-ID');
            document.getElementById('price-range').value = Math.min(100000, Math.max(15000, maxPerPortion));
            document.getElementById('range-max-label').innerText = 'Maks. Rp' + maxPerPortion.toLocaleString('id-ID');
        }

        // 3. Fungsi Sync Slider ke Input
        function calculateBudgetFromSlider() {
            const sliderVal = parseFloat(document.getElementById('price-range').value);
            const portion = parseFloat(document.getElementById('input-portion').value) || 80;

            const totalBudget = sliderVal * portion;
            document.getElementById('input-budget').value = totalBudget;
            document.getElementById('max-per-portion').innerText = 'Rp' + sliderVal.toLocaleString('id-ID');
            document.getElementById('range-max-label').innerText = 'Maks. Rp' + sliderVal.toLocaleString('id-ID');
        }

    </script>
</body>

</html>

@endsection
