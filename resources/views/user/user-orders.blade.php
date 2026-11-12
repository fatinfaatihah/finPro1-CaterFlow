@extends('layouts.appUser')

@section('content')

    <!-- KONTEN UTAMA RIWAYAT PESANAN -->
    <main class="max-w-4xl mx-auto w-full px-6 py-12 flex-1">

        <!-- HEADER SEKSI -->
        <div class="text-center mb-10">
            <span class="text-[10px] font-bold tracking-widest text-brand-terracota uppercase block mb-2">PANTAU DENGAN
                MUDAH</span>
            <h1 class="font-serif text-3xl md:text-5xl text-brand-brown font-normal mb-3">Riwayat Pesanan</h1>
            <p class="text-brand-muted text-xs md:text-sm">Semua kabar pesanan Anda tersimpan rapi di sini.</p>
        </div>

        <!-- DAFTAR CARD RIWAYAT PESANAN -->
        <div class="space-y-6">

            <!-- CARD 1: CF-1048 (STATUS PENDING) -->
            <div class="bg-white rounded-3xl border border-brand-creamDark p-6 shadow-sm">
                <!-- Row 1: Nomor Pesanan & Badge Status -->
                <div class="flex items-center justify-between pb-4 border-b border-brand-creamDark/60 mb-5">
                    <div>
                        <span class="text-[10px] text-brand-muted block uppercase tracking-wider font-semibold">Nomor
                            pesanan</span>
                        <h3 class="font-bold text-sm md:text-base text-brand-brown">CF-1048</h3>
                    </div>
                    <span
                        class="px-4 py-1.5 rounded-full text-xs font-semibold bg-[#FDF3E7] text-[#D9822B]">Pending</span>
                </div>

                <!-- Row 2: Grid Detail Information -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <!-- Tanggal Acara -->
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-cream text-brand-terracota flex items-center justify-center shrink-0 border border-brand-creamDark">
                            <i class="fa-regular fa-calendar text-xs"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-brand-muted block">Tanggal acara</span>
                            <span class="text-xs font-bold text-brand-brown">18 Apr 2026 • 11:00</span>
                        </div>
                    </div>

                    <!-- Detail Pesanan -->
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-cream text-brand-terracota flex items-center justify-center shrink-0 border border-brand-creamDark">
                            <i class="fa-solid fa-box text-xs"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-brand-muted block">Pesanan</span>
                            <span class="text-xs font-bold text-brand-brown">Nasi Box Nusantara - 50 porsi</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-cream text-brand-terracota flex items-center justify-center shrink-0 border border-brand-creamDark">
                            <i class="fa-solid fa-wallet text-xs"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-brand-muted block">Total</span>
                            <span class="text-xs font-bold text-brand-brown">Rp1.750.000</span>
                        </div>
                    </div>
                </div>

                <!-- Row 3: Action Button Kanan -->
                <div class="flex justify-end pt-2">
                    <a href="admin-inquiries.html"
                        class="px-5 py-2.5 bg-[#FAF3EC] border border-[#F2DFCE] text-[#A6613B] hover:bg-brand-terracota hover:text-white rounded-2xl text-xs font-semibold transition-all flex items-center gap-2">
                        Pesanan belum dikirim? Tanyakan <i class="fa-regular fa-comment-dots text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- CARD 2: CF-1045 (STATUS SELESAI) -->
            <div class="bg-white rounded-3xl border border-brand-creamDark p-6 shadow-sm">
                <!-- Row 1: Nomor Pesanan & Badge Status -->
                <div class="flex items-center justify-between pb-4 border-b border-brand-creamDark/60 mb-5">
                    <div>
                        <span class="text-[10px] text-brand-muted block uppercase tracking-wider font-semibold">Nomor
                            pesanan</span>
                        <h3 class="font-bold text-sm md:text-base text-brand-brown">CF-1045</h3>
                    </div>
                    <span
                        class="px-4 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Selesai</span>
                </div>

                <!-- Row 2: Grid Detail Information -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <!-- Tanggal Acara -->
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-cream text-brand-terracota flex items-center justify-center shrink-0 border border-brand-creamDark">
                            <i class="fa-regular fa-calendar text-xs"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-brand-muted block">Tanggal acara</span>
                            <span class="text-xs font-bold text-brand-brown">12 Apr 2026 • 09:00</span>
                        </div>
                    </div>

                    <!-- Detail Pesanan -->
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-cream text-brand-terracota flex items-center justify-center shrink-0 border border-brand-creamDark">
                            <i class="fa-solid fa-box text-xs"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-brand-muted block">Pesanan</span>
                            <span class="text-xs font-bold text-brand-brown">Snack Box Senja - 60 porsi</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-cream text-brand-terracota flex items-center justify-center shrink-0 border border-brand-creamDark">
                            <i class="fa-solid fa-wallet text-xs"></i>
                        </div>
                        <div>
                            <span class="text-[10px] text-brand-muted block">Total</span>
                            <span class="text-xs font-bold text-brand-brown">Rp1.320.000</span>
                        </div>
                    </div>
                </div>

                <!-- Row 3: Action Button Kanan -->
                <div class="flex justify-end pt-2">
                    <button
                        class="px-5 py-2.5 bg-white border border-brand-creamDark hover:border-amber-400 text-brand-brown rounded-2xl text-xs font-semibold transition-all flex items-center gap-2 shadow-sm">
                        Beri Rating & Ulasan
                        <span class="text-amber-400 tracking-tighter text-xs">★★★★★</span>
                    </button>
                </div>
            </div>

        </div>

    </main>

</body>

</html>
@endsection
