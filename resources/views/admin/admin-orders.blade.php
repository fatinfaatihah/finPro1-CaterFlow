@extends ('layouts.app')

@section ('content')
    

        <!-- KONTEN UTAMA ADMIN -->
        <main class="ml-64 flex-1 p-8">

            <!-- TOPBAR HEADER -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <small class="text-[11px] text-brand-muted">Panel Admin</small>
                    <h2 class="font-bold text-xs text-brand-brown">Daftar Pesanan</h2>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="w-9 h-9 rounded-full bg-white border border-brand-creamDark flex items-center justify-center text-brand-brown hover:bg-brand-cream transition-colors">
                        <i class="fa-regular fa-image text-sm"></i>
                    </button>
                    <div
                        class="w-8 h-8 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-xs">
                        CF
                    </div>
                </div>
            </div>

            <!-- JUDUL SEKSI -->
            <div class="mb-6">
                <h1 class="font-serif text-3xl md:text-4xl text-brand-brown font-normal mb-1">Daftar Pesanan</h1>
                <p class="text-brand-muted text-xs md:text-sm">Kelola pembayaran, jadwal, dan detail pesanan pelanggan.
                </p>
            </div>

            <!-- FILTER TAB STATUS -->
            <div class="flex flex-wrap items-center gap-2 mb-6">
                <button
                    class="px-4 py-1.5 rounded-full bg-brand-brown text-white text-xs font-semibold flex items-center gap-2 shadow-sm">
                    Semua <span
                        class="w-4 h-4 rounded-full bg-white text-brand-brown text-[10px] flex items-center justify-center font-bold">4</span>
                </button>
                <button
                    class="px-4 py-1.5 rounded-full bg-white border border-brand-creamDark text-brand-dark text-xs font-medium hover:bg-brand-cream transition-colors flex items-center gap-1.5">
                    Pending <span
                        class="px-1.5 py-0.2 bg-brand-cream text-brand-muted rounded-full text-[10px]">1</span>
                </button>
                <button
                    class="px-4 py-1.5 rounded-full bg-white border border-brand-creamDark text-brand-dark text-xs font-medium hover:bg-brand-cream transition-colors flex items-center gap-1.5">
                    DP <span class="px-1.5 py-0.2 bg-brand-cream text-brand-muted rounded-full text-[10px]">1</span>
                </button>
                <button
                    class="px-4 py-1.5 rounded-full bg-white border border-brand-creamDark text-brand-dark text-xs font-medium hover:bg-brand-cream transition-colors flex items-center gap-1.5">
                    Lunas <span class="px-1.5 py-0.2 bg-brand-cream text-brand-muted rounded-full text-[10px]">1</span>
                </button>
                <button
                    class="px-4 py-1.5 rounded-full bg-white border border-brand-creamDark text-brand-dark text-xs font-medium hover:bg-brand-cream transition-colors flex items-center gap-1.5">
                    Selesai <span
                        class="px-1.5 py-0.2 bg-brand-cream text-brand-muted rounded-full text-[10px]">1</span>
                </button>
            </div>

            <!-- TABEL DAFTAR PESANAN -->
            <div class="bg-white rounded-2xl border border-brand-creamDark overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-[#FAF6F0] border-b border-brand-creamDark text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                                <th class="py-4 px-6">ID PESANAN</th>
                                <th class="py-4 px-6">PELANGGAN</th>
                                <th class="py-4 px-6">JADWAL ACARA</th>
                                <th class="py-4 px-6">TOTAL</th>
                                <th class="py-4 px-6">STATUS</th>
                                <th class="py-4 px-6">BUKTI BAYAR</th>
                                <th class="py-4 px-6 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-creamDark/50 text-xs">

                            <!-- Baris 1: CF-1048 -->
                            <tr class="hover:bg-brand-cream/40 transition-colors">
                                <td class="py-4 px-6 font-bold text-brand-brown">CF-1048</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-brand-brown">Alya Putri</div>
                                    <div class="text-[10px] text-brand-muted">Kemang, Jakarta Selatan</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-brand-brown">18 Apr 2026</div>
                                    <div class="text-[10px] text-brand-muted">11:00 WIB</div>
                                </td>
                                <td class="py-4 px-6 font-bold text-brand-brown">Rp1.750.000</td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FDF3E7] text-[#D9822B]">Pending</span>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="#"
                                        class="inline-flex items-center gap-1.5 text-brand-terracota hover:underline text-[11px]">
                                        <i class="fa-solid fa-download text-[10px]"></i> bukti-transfer-alya.jpg
                                    </a>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <button
                                        class="px-3 py-1 rounded-lg border border-brand-creamDark text-brand-brown hover:bg-brand-terracota hover:text-white transition-colors text-xs inline-flex items-center gap-1">
                                        <i class="fa-regular fa-pen-to-square text-[11px]"></i> Edit
                                    </button>
                                </td>
                            </tr>

                            <!-- Baris 2: CF-1047 -->
                            <tr class="hover:bg-brand-cream/40 transition-colors">
                                <td class="py-4 px-6 font-bold text-brand-brown">CF-1047</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-brand-brown">Bima Santoso</div>
                                    <div class="text-[10px] text-brand-muted">Menteng, Jakarta Pusat</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-brand-brown">20 Apr 2026</div>
                                    <div class="text-[10px] text-brand-muted">18:30 WIB</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-brand-brown">Rp4.350.000</div>
                                    <div class="text-[9px] text-brand-muted">+ ongkir Rp150.000</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[#EBF3FA] text-[#2980B9]">DP</span>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="#"
                                        class="inline-flex items-center gap-1.5 text-brand-terracota hover:underline text-[11px]">
                                        <i class="fa-solid fa-download text-[10px]"></i> bukti-dp-bima.png
                                    </a>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <button
                                        class="px-3 py-1 rounded-lg border border-brand-creamDark text-brand-brown hover:bg-brand-terracota hover:text-white transition-colors text-xs inline-flex items-center gap-1">
                                        <i class="fa-regular fa-pen-to-square text-[11px]"></i> Edit
                                    </button>
                                </td>
                            </tr>

                            <!-- Baris 3: CF-1046 -->
                            <tr class="hover:bg-brand-cream/40 transition-colors">
                                <td class="py-4 px-6 font-bold text-brand-brown">CF-1046</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-brand-brown">Nadya Kirana</div>
                                    <div class="text-[10px] text-brand-muted">Cibubur, Jakarta Timur</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-brand-brown">22 Apr 2026</div>
                                    <div class="text-[10px] text-brand-muted">12:00 WIB</div>
                                </td>
                                <td class="py-4 px-6 font-bold text-brand-brown">Rp2.700.000</td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[#EAFAF1] text-[#27AE60]">Lunas</span>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="#"
                                        class="inline-flex items-center gap-1.5 text-brand-terracota hover:underline text-[11px]">
                                        <i class="fa-solid fa-download text-[10px]"></i> transfer-lunas-nadya.pdf
                                    </a>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <button
                                        class="px-3 py-1 rounded-lg border border-brand-creamDark text-brand-brown hover:bg-brand-terracota hover:text-white transition-colors text-xs inline-flex items-center gap-1">
                                        <i class="fa-regular fa-pen-to-square text-[11px]"></i> Edit
                                    </button>
                                </td>
                            </tr>

                            <!-- Baris 4: CF-1045 -->
                            <tr class="hover:bg-brand-cream/40 transition-colors">
                                <td class="py-4 px-6 font-bold text-brand-brown">CF-1045</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-brand-brown">Raka Pradana</div>
                                    <div class="text-[10px] text-brand-muted">Kuningan, Jakarta Selatan</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-brand-brown">12 Apr 2026</div>
                                    <div class="text-[10px] text-brand-muted">09:00 WIB</div>
                                </td>
                                <td class="py-4 px-6 font-bold text-brand-brown">Rp1.320.000</td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-3 py-1 rounded-full text-[11px] font-semibold bg-gray-200 text-gray-700">Selesai</span>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="#"
                                        class="inline-flex items-center gap-1.5 text-brand-terracota hover:underline text-[11px]">
                                        <i class="fa-solid fa-download text-[10px]"></i> transfer-raka.jpg
                                    </a>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <button
                                        class="px-3 py-1 rounded-lg border border-brand-creamDark text-brand-brown hover:bg-brand-terracota hover:text-white transition-colors text-xs inline-flex items-center gap-1">
                                        <i class="fa-regular fa-pen-to-square text-[11px]"></i> Edit
                                    </button>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>

</html>
@endsection