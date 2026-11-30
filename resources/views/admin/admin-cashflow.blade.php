@extends ('layouts.app')

@section ('content')
<!-- KONTEN UTAMA ADMIN -->
<main class="ml-64 flex-1 p-8">

    <!-- TOPBAR HEADER -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <small class="text-[11px] text-brand-muted">Panel Admin</small>
            <h2 class="font-bold text-xs text-brand-brown">Pencatatan Kas</h2>
        </div>
        <div class="flex items-center gap-3">
            <button
                class="w-9 h-9 rounded-full bg-white border border-brand-creamDark flex items-center justify-center text-brand-brown hover:bg-brand-cream transition-colors">
                <i class="fa-regular fa-bell text-sm"></i>
            </button>
            <div
                class="w-8 h-8 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-xs">
                CF
            </div>
        </div>
    </div>

    <!-- JUDUL & TOMBOL AKSI -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="font-serif text-3xl md:text-4xl text-brand-brown font-normal mb-1">Pencatatan Kas</h1>
            <p class="text-brand-muted text-xs md:text-sm">Ringkasan arus kas dan transaksi CaterFlow.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.cashflow', ['action' => 'pemasukan']) }}"
                class="px-5 py-2.5 bg-white border border-brand-brown text-brand-brown hover:bg-brand-cream rounded-xl text-xs font-semibold shadow-sm flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Pemasukan
            </a>
            <a href="{{ route('admin.cashflow', ['action' => 'pengeluaran']) }}"
                class="px-5 py-2.5 bg-brand-terracota hover:bg-[#A85E38] text-white rounded-xl text-xs font-semibold shadow-md flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Pengeluaran
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI SUKSES -->
    @if(session('success'))
    <div class="mb-6 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- FORM TAMBAH PEMASUKAN / PENGELUARAN -->
    @if(request('action') == 'pemasukan' || request('action') == 'pengeluaran')
    <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm mb-8">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-brand-creamDark/60">
            <h3 class="font-serif text-xl font-medium text-brand-brown">
                @if(request('action') == 'pemasukan')
                    Tambah Pemasukan Baru
                @else
                    Tambah Pengeluaran Baru
                @endif
            </h3>
            <a href="{{ route('admin.cashflow') }}" class="text-xs font-semibold text-brand-muted hover:text-brand-brown">
                Batal
            </a>
        </div>

        <form action="{{ route('admin.cashflow.store') }}" method="POST"
            class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            <input type="hidden" name="type" value="{{ request('action') }}">

            <div class="md:col-span-4">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Judul Transaksi</label>
                <input type="text" name="title" required
                    placeholder="@if(request('action') == 'pemasukan') Contoh: Pendapatan konsultasi acara @else Contoh: Belanja bahan segar @endif"
                    class="w-full px-4 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Keterangan (Opsional)</label>
                <input type="text" name="description"
                    placeholder="@if(request('action') == 'pemasukan') Contoh: Pemasukan manual / Nama klien @else Contoh: Pasar Induk @endif"
                    class="w-full px-4 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Nominal (Rp)</label>
                <input type="number" name="amount" min="1" required placeholder="350000"
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Tanggal</label>
                <input type="date" name="transaction_date" required value="{{ date('Y-m-d') }}"
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-1">
                <button type="submit"
                    class="w-full py-2 bg-brand-terracota hover:bg-[#A85E38] text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- 3 SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <!-- Card 1: Total Pemasukan -->
        <div class="bg-white p-6 rounded-2xl border border-brand-creamDark shadow-sm">
            <span class="text-[11px] text-brand-muted block mb-3">Total Pemasukan</span>
            <div class="font-serif text-3xl font-bold text-brand-brown mb-2">
                Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
            </div>
            <span class="text-[10px] text-brand-muted">{{ $jumlahPemasukan }} transaksi pemasukan</span>
        </div>

        <!-- Card 2: Total Pengeluaran -->
        <div class="bg-white p-6 rounded-2xl border border-brand-creamDark shadow-sm">
            <span class="text-[11px] text-brand-muted block mb-3">Total Pengeluaran</span>
            <div class="font-serif text-3xl font-bold text-brand-brown mb-2">
                Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
            </div>
            <span class="text-[10px] text-brand-muted">{{ $jumlahPengeluaran }} transaksi pengeluaran</span>
        </div>

        <!-- Card 3: Saldo Bersih (Latar Cokelat Tua) -->
        <div class="bg-brand-brown text-white p-6 rounded-2xl shadow-md">
            <span class="text-[11px] text-brand-creamDark block mb-3">Saldo Bersih</span>
            <div class="font-serif text-3xl font-bold text-amber-50 mb-2">
                Rp{{ number_format($saldoBersih, 0, ',', '.') }}
            </div>
            <span class="text-[10px] text-[#A88B7D]">Periode {{ now()->translatedFormat('F Y') }}</span>
        </div>

    </div>

    <!-- PANEL TRANSAKSI TERBARU -->
    <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm">

        <div class="flex items-center justify-between mb-6 pb-4 border-b border-brand-creamDark/60">
            <div>
                <h3 class="font-serif text-xl font-medium text-brand-brown">Transaksi Terbaru</h3>
                <small class="text-[10px] text-brand-muted">{{ now()->translatedFormat('F Y') }}</small>
            </div>
            <form action="{{ route('admin.cashflow') }}" method="GET">
                <select name="filter" onchange="this.form.submit()"
                    class="px-4 py-2 rounded-xl border border-brand-creamDark text-xs bg-white text-brand-dark focus:outline-none focus:border-brand-terracota transition-colors">
                    <option value="bulan-ini" @if($filter == 'bulan-ini') selected @endif>Bulan ini</option>
                    <option value="bulan-lalu" @if($filter == 'bulan-lalu') selected @endif>Bulan lalu</option>
                    <option value="tahun-ini" @if($filter == 'tahun-ini') selected @endif>Tahun ini</option>
                    <option value="semua" @if($filter == 'semua') selected @endif>Semua waktu</option>
                </select>
            </form>
        </div>

        <!-- LIST TRANSAKSI -->
        <div class="space-y-4">

            @forelse($transactions as $item)
            <div class="flex items-center justify-between py-2 border-b border-brand-cream/60 last:border-0">
                <div class="flex items-center gap-4">
                    @if($item->type == 'pemasukan')
                    <div
                        class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-arrow-up text-xs"></i>
                    </div>
                    @else
                    <div
                        class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-arrow-down text-xs"></i>
                    </div>
                    @endif

                    <div>
                        <h4 class="text-xs font-bold text-brand-brown">{{ $item->title }}</h4>
                        <span class="text-[10px] text-brand-muted block">
                            @if($item->description)
                                {{ $item->description }} •
                            @endif
                            {{ \Carbon\Carbon::parse($item->transaction_date)->format('d M Y') }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if($item->type == 'pemasukan')
                        <span class="text-xs font-bold text-emerald-600">+Rp{{ number_format($item->amount, 0, ',', '.') }}</span>
                    @else
                        <span class="text-xs font-bold text-rose-600">-Rp{{ number_format($item->amount, 0, ',', '.') }}</span>
                    @endif

                    <form action="{{ route('admin.cashflow.destroy', $item->id) }}" method="POST"
                        onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-rose-500 text-xs transition-colors" title="Hapus">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-center text-xs text-brand-muted py-6">
                Belum ada transaksi kas pada periode ini. Klik <strong>+ Tambah Pemasukan</strong> atau <strong>+ Tambah Pengeluaran</strong> untuk mencatat transaksi.
            </p>
            @endforelse

        </div>

    </div>

</main>
@endsection