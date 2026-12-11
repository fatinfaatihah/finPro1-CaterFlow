@extends('layouts.app')

@section('content')
    <!-- KONTEN UTAMA KALENDER -->
    <main id="calendar-page" class="ml-64 flex-1 min-w-0 p-8" data-schedules='@json($orders ?? [])'>
        <div class="flex items-center justify-between mb-8">
            <div>
                <small class="text-[11px] text-brand-muted">Panel Admin</small>
                <h2 class="font-bold text-xs text-brand-brown">Kalender</h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-white border border-brand-creamDark flex items-center justify-center text-brand-brown">
                    <i class="fa-regular fa-image text-xs"></i>
                </div>
                <div class="w-9 h-9 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-xs">
                    CF
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between gap-4 mb-8">
            <h1 class="font-serif text-3xl md:text-4xl text-brand-brown">Kalender Pesanan</h1>
            <div class="flex items-center gap-3 shrink-0">
                <button type="button" onclick="openModal()" class="px-5 py-2.5 bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold rounded-2xl shadow-sm transition-all flex items-center gap-2 whitespace-nowrap">
                    <i class="fa-solid fa-plus"></i> Tambah Jadwal
                </button>
                <!-- TOGGLE VIEW MODE (BULANAN / MINGGUAN) -->
                <div class="bg-white border border-brand-creamDark p-1 rounded-2xl flex text-xs shrink-0">
                    <button type="button" id="btn-monthly" onclick="switchView('monthly')" class="px-4 py-1.5 bg-brand-brown text-white font-semibold rounded-xl transition-all">Bulanan</button>
                    <button type="button" id="btn-weekly" onclick="switchView('weekly')" class="px-4 py-1.5 text-brand-muted font-medium hover:text-brand-brown transition-all">Mingguan</button>
                </div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="bg-white rounded-3xl p-6 border border-brand-creamDark shadow-sm mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="w-full md:w-1/2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Cari jadwal</label>
                <input type="text" id="search-input" oninput="renderCalendar()" placeholder="Nama pelanggan, ID, atau menu..." class="w-full px-4 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>
            <div class="w-full md:w-1/3">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Status pesanan</label>
                <select id="status-filter" onchange="renderCalendar()" class="w-full px-4 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota bg-white">
                    <option value="Semua">Semua Status</option>
                    <option value="Pending">Pending</option>
                    <option value="DP">DP (Uang Muka)</option>
                    <option value="Lunas">Lunas</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>
            <div class="text-right shrink-0">
                <span id="total-count" class="text-lg font-bold text-brand-brown block">0</span>
                <small class="text-[10px] text-brand-muted">jadwal ditampilkan</small>
            </div>
        </div>

        <!-- NAVIGASI TANGGAL & GRID KALENDER -->
        <div class="bg-white rounded-3xl border border-brand-creamDark shadow-sm overflow-hidden">
            <div class="p-6 border-b border-brand-creamDark flex items-center gap-4">
                <button type="button" onclick="navigateDate(-1)" class="w-8 h-8 rounded-full border border-brand-creamDark flex items-center justify-center text-brand-brown hover:bg-brand-cream transition-all">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <h3 id="current-period-text" class="font-serif text-2xl font-bold text-brand-brown">Desember 2026</h3>
                <button type="button" onclick="navigateDate(1)" class="w-8 h-8 rounded-full border border-brand-creamDark flex items-center justify-center text-brand-brown hover:bg-brand-cream transition-all">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
            </div>

            <!-- DYNAMIC GRID KALENDER -->
            <div class="grid grid-cols-7 text-center border-b border-brand-creamDark bg-brand-cream/30 text-xs font-semibold text-brand-muted py-3">
                <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
            </div>

            <div id="calendar-grid" class="grid grid-cols-7 auto-rows-fr bg-brand-creamDark/20 gap-[1px]">
                <!-- Tampilan grid di-render dinamis sesuai mode (Bulanan / Mingguan) -->
            </div>
        </div>
    </main>

    <!-- MODAL POP-UP TAMBAH JADWAL -->
    <div id="scheduleModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-3xl w-full max-w-md p-6 border border-brand-creamDark shadow-xl">
            <div class="flex justify-between items-center pb-4 border-b border-brand-creamDark mb-4">
                <h3 class="font-serif text-xl font-bold text-brand-brown">Tambah Jadwal Katering</h3>
                <button type="button" onclick="closeModal()" class="text-brand-muted hover:text-brand-brown">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <form onsubmit="saveSchedule(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-brown mb-1">Nama Pemesan / Acara</label>
                    <input type="text" id="input-name" required placeholder="Contoh: Acara Syukuran Alya" class="w-full px-4 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-brand-brown mb-1">Tanggal</label>
                        <input type="date" id="input-date" required class="w-full px-3 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-brown mb-1">Jam Acara</label>
                        <input type="time" id="input-time" required class="w-full px-3 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-brand-brown mb-1">Pilih Menu</label>
                        <select id="input-menu" class="w-full px-3 py-2.5 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
                            <option>Nasi Box Nusantara</option>
                            <option>Snack Box Senja</option>
                            <option>Prasmanan Saji Keluarga</option>
                            <option>Dessert Box Cokelat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-brown mb-1">Status Pesanan</label>
                        <select id="input-status" class="w-full px-3 py-2.5 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota font-semibold">
                            <option value="Pending">Pending</option>
                            <option value="DP">DP</option>
                            <option value="Lunas">Lunas</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-brown mb-1">Jumlah Porsi</label>
                    <input type="number" id="input-portion" min="1" placeholder="50" class="w-full px-4 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
                </div>
                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-xl border border-brand-creamDark text-xs font-semibold text-brand-muted hover:bg-brand-cream">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-brand-terracota hover:bg-[#A85E38] text-white text-xs font-semibold">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MEMANGGIL FILE JAVASCRIPT EKSTERNAL -->
    <script src="{{ asset('assets/js/admin-calender.js') }}"></script>
@endsection