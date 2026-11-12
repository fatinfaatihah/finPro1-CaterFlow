@extends ('layouts.app')

@section ('content')
    
        <!-- KONTEN UTAMA ADMIN -->
        <main class="ml-64 flex-1 p-8">

            <!-- TOPBAR HEADER -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <small class="text-[11px] text-brand-muted">Panel Admin</small>
                    <h2 class="font-bold text-xs text-brand-brown">Pertanyaan Masuk</h2>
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
            <div class="mb-8">
                <h1 class="font-serif text-3xl md:text-4xl text-brand-brown font-normal mb-1">Pertanyaan Masuk</h1>
                <p class="text-brand-muted text-xs md:text-sm">Jawab pertanyaan konfirmasi dari pelanggan.</p>
            </div>

            <!-- DAFTAR PERTANYAAN CARDS -->
            <div class="space-y-6">

                <!-- KARTU 1: ALYA PUTRI -->
                <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-[#D4A373] text-white flex items-center justify-center font-bold text-sm">
                                A
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-brand-brown">Alya Putri</h3>
                                <p class="text-[11px] text-brand-muted">Pesanan CF-1048 • 10 menit lalu</p>
                            </div>
                        </div>
                        <span
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800">Baru</span>
                    </div>

                    <!-- Bubble Pertanyaan -->
                    <div class="bg-[#FAF6F0] p-4 rounded-xl text-xs text-brand-dark mb-4 border border-brand-cream/60">
                        Apakah pesanan saya sudah masuk jadwal produksi? Acara dimulai jam 11.00.
                    </div>

                    <!-- Form Balasan -->
                    <form action="#" method="POST" class="flex flex-col sm:flex-row gap-3">
                        <textarea rows="2" placeholder="Tulis balasan untuk pelanggan..."
                            class="flex-1 p-3 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors resize-none"></textarea>
                        <button type="submit"
                            class="px-6 py-3 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-xl shadow-md transition-colors self-end sm:self-auto h-fit">
                            Kirim Balasan
                        </button>
                    </form>
                </div>

                <!-- KARTU 2: BIMA SANTOSO -->
                <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-[#B5838D] text-white flex items-center justify-center font-bold text-sm">
                                B
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-brand-brown">Bima Santoso</h3>
                                <p class="text-[11px] text-brand-muted">Pesanan CF-1047 • 10 menit lalu</p>
                            </div>
                        </div>
                        <span
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800">Baru</span>
                    </div>

                    <!-- Bubble Pertanyaan -->
                    <div class="bg-[#FAF6F0] p-4 rounded-xl text-xs text-brand-dark mb-4 border border-brand-cream/60">
                        Bolehkah alamat pengantaran saya ubah ke gedung sebelah?
                    </div>

                    <!-- Form Balasan -->
                    <form action="#" method="POST" class="flex flex-col sm:flex-row gap-3">
                        <textarea rows="2" placeholder="Tulis balasan untuk pelanggan..."
                            class="flex-1 p-3 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors resize-none"></textarea>
                        <button type="submit"
                            class="px-6 py-3 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-xl shadow-md transition-colors self-end sm:self-auto h-fit">
                            Kirim Balasan
                        </button>
                    </form>
                </div>

                <!-- KARTU 3: NADYA KIRANA -->
                <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-[#6B705C] text-white flex items-center justify-center font-bold text-sm">
                                N
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-brand-brown">Nadya Kirana</h3>
                                <p class="text-[11px] text-brand-muted">Pesanan CF-1046 • 10 menit lalu</p>
                            </div>
                        </div>
                        <span
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800">Baru</span>
                    </div>

                    <!-- Bubble Pertanyaan -->
                    <div class="bg-[#FAF6F0] p-4 rounded-xl text-xs text-brand-dark mb-4 border border-brand-cream/60">
                        Mohon konfirmasi apakah tambahan 10 porsi sudah tercatat.
                    </div>

                    <!-- Form Balasan -->
                    <form action="#" method="POST" class="flex flex-col sm:flex-row gap-3">
                        <textarea rows="2" placeholder="Tulis balasan untuk pelanggan..."
                            class="flex-1 p-3 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors resize-none"></textarea>
                        <button type="submit"
                            class="px-6 py-3 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-xl shadow-md transition-colors self-end sm:self-auto h-fit">
                            Kirim Balasan
                        </button>
                    </form>
                </div>

            </div>

        </main>
    </div>

</body>

</html>
@endsection