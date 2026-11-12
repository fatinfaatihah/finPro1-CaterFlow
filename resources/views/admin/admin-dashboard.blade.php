@extends ('layouts.app')

@section ('content')

        <!-- KONTEN UTAMA ADMIN -->
        <main class="ml-64 flex-1 p-8">

            <!-- TOPBAR -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <small class="text-xs text-brand-muted">Halaman / Dashboard</small>
                    <h2 class="font-serif text-2xl text-brand-brown font-semibold">Overview System</h2>
                </div>
                <div class="flex items-center gap-4">
                    <button
                        class="w-10 h-10 rounded-full bg-white border border-brand-creamDark flex items-center justify-center text-brand-brown hover:bg-brand-cream transition-colors relative">
                        <i class="fa-regular fa-bell"></i>
                        <span
                            class="w-2.5 h-2.5 bg-brand-terracota rounded-full absolute top-2 right-2 border-2 border-white"></span>
                    </button>
                    <div
                        class="w-9 h-9 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-xs">
                        AD
                    </div>
                </div>
            </div>

            <!-- GREETING BANNER -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <h1 class="font-serif text-3xl text-brand-brown font-normal mb-1">Selamat Datang, Admin!</h1>
                    <p class="text-brand-muted text-sm">Berikut adalah ringkasan performa katering CaterFlow hari ini.
                    </p>
                </div>
                <div
                    class="bg-white border border-brand-creamDark px-4 py-2.5 rounded-xl text-xs text-brand-brown font-medium flex items-center gap-2.5 shadow-sm w-fit">
                    <i class="fa-regular fa-calendar text-brand-terracota"></i>
                    <span>Kamis, 5 November 2026</span>
                </div>
            </div>

            <!-- 4 STAT CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <!-- Card 1 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-brand-creamDark flex justify-between items-start shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="text-xs text-brand-muted block mb-2">Total Pesanan</span>
                        <div class="font-serif text-2xl font-bold text-brand-brown mb-1">128</div>
                        <span class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                            <i class="fa-solid fa-arrow-trend-up"></i> +12% minggu ini
                        </span>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-[#FDF0ED] text-brand-terracota flex items-center justify-center text-lg">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                </div>

                <!-- Card 2 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-brand-creamDark flex justify-between items-start shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="text-xs text-brand-muted block mb-2">Pendapatan Bulan Ini</span>
                        <div class="font-serif text-2xl font-bold text-brand-brown mb-1">Rp42.5M</div>
                        <span class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                            <i class="fa-solid fa-arrow-trend-up"></i> +8% dari target
                        </span>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-[#F7EBE1] text-brand-brown flex items-center justify-center text-lg">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>

                <!-- Card 3 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-brand-creamDark flex justify-between items-start shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="text-xs text-brand-muted block mb-2">Pesanan Pending</span>
                        <div class="font-serif text-2xl font-bold text-brand-brown mb-1">5</div>
                        <span class="text-xs text-amber-600 font-semibold">Perlu Konfirmasi DP</span>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-[#FDF3E7] text-amber-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>

                <!-- Card 4 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-brand-creamDark flex justify-between items-start shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <span class="text-xs text-brand-muted block mb-2">Katering Selesai</span>
                        <div class="font-serif text-2xl font-bold text-brand-brown mb-1">114</div>
                        <span class="text-xs text-brand-muted">Telah Terkirim</span>
                    </div>
                    <div
                        class="w-11 h-11 rounded-xl bg-[#F4E4D7] text-brand-brown flex items-center justify-center text-lg">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
            </div>

            <!-- PANEL DETAIL (Jadwal Terdekat & Ringkasan Status) -->
            <div class="grid lg:grid-cols-3 gap-6">

                <!-- Jadwal Katering Terdekat (2/3 width) -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="font-serif text-xl font-bold text-brand-brown">Jadwal Pengiriman Terdekat</h3>
                            <p class="text-xs text-brand-muted">Pesanan yang harus disiapkan hari ini & besok</p>
                        </div>
                        <a href="#"
                            class="text-xs font-semibold text-brand-terracota hover:underline flex items-center gap-1">
                            Lihat Semua <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>

                    <div class="space-y-4">
                        <!-- Item 1 -->
                        <div
                            class="flex items-center justify-between p-4 rounded-xl border border-[#F0E2D8] bg-brand-cream/30 hover:bg-brand-cream transition-colors">
                            <div class="flex items-center gap-4">
                                <div
                                    class="bg-brand-cream rounded-xl p-2.5 text-center min-w-[56px] border border-brand-creamDark">
                                    <span class="text-lg font-bold text-brand-brown block leading-none">05</span>
                                    <span
                                        class="text-[10px] font-bold text-brand-terracota uppercase tracking-wider">NOV</span>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-brand-brown">Acara Syukuran PT Maju Bersama</h4>
                                    <p class="text-xs text-brand-muted">150 Porsi Nasi Ayam Bakar • Gedung Palma Lt. 4
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 block mb-1">LUNAS</span>
                                <span class="text-xs text-brand-muted font-medium">11:30 WIB</span>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div
                            class="flex items-center justify-between p-4 rounded-xl border border-[#F0E2D8] bg-brand-cream/30 hover:bg-brand-cream transition-colors">
                            <div class="flex items-center gap-4">
                                <div
                                    class="bg-brand-cream rounded-xl p-2.5 text-center min-w-[56px] border border-brand-creamDark">
                                    <span class="text-lg font-bold text-brand-brown block leading-none">06</span>
                                    <span
                                        class="text-[10px] font-bold text-brand-terracota uppercase tracking-wider">NOV</span>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-brand-brown">Ulang Tahun Anisa</h4>
                                    <p class="text-xs text-brand-muted">80 Porsi Rice Box Seafood • Jl. Angsana No. 12
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 block mb-1">DP
                                    50%</span>
                                <span class="text-xs text-brand-muted font-medium">16:00 WIB</span>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div
                            class="flex items-center justify-between p-4 rounded-xl border border-[#F0E2D8] bg-brand-cream/30 hover:bg-brand-cream transition-colors">
                            <div class="flex items-center gap-4">
                                <div
                                    class="bg-brand-cream rounded-xl p-2.5 text-center min-w-[56px] border border-brand-creamDark">
                                    <span class="text-lg font-bold text-brand-brown block leading-none">07</span>
                                    <span
                                        class="text-[10px] font-bold text-brand-terracota uppercase tracking-wider">NOV</span>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-brand-brown">Seminar UMKM Jabodetabek</h4>
                                    <p class="text-xs text-brand-muted">200 Porsi Buffet Prasmanan • Hall B Convention
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 block mb-1">PENDING</span>
                                <span class="text-xs text-brand-muted font-medium">09:00 WIB</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Status Pesanan (1/3 width) -->
                <div
                    class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <h3 class="font-serif text-xl font-bold text-brand-brown mb-1">Status Pesanan</h3>
                        <p class="text-xs text-brand-muted mb-6">Persentase alur transaksi aktif</p>

                        <div class="text-center py-4 my-2 border-y border-brand-creamDark">
                            <span class="font-serif text-5xl font-bold text-brand-brown block">128</span>
                            <span class="text-xs text-brand-muted">Total Transaksi Masuk</span>
                        </div>
                    </div>

                    <div class="space-y-3 pt-4">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                <span class="text-brand-dark">Menunggu Konfirmasi</span>
                            </div>
                            <span class="font-bold text-brand-brown">5 (4%)</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                                <span class="text-brand-dark">DP Terbayar</span>
                            </div>
                            <span class="font-bold text-brand-brown">9 (7%)</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                                <span class="text-brand-dark">Lunas & Diproses</span>
                            </div>
                            <span class="font-bold text-brand-brown">114 (89%)</span>
                        </div>
                    </div>
                </div>

            </div>

        </main>
    </div>

</body>

</html>
@endsection
