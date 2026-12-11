@extends('layouts.app')

@section('content')
<main class="flex-1 ml-64 p-6 md:p-10 max-w-6xl w-full">
    <div class="mb-8">
        <div class="text-xs text-brand-muted mb-1">Panel Admin / Metode Pembayaran</div>
        <h1 class="font-serif text-3xl text-brand-brown font-bold">Kelola Metode Pembayaran</h1>
        <p class="text-xs text-brand-muted mt-1">Atur rekening bank atau e-wallet yang tampil di halaman checkout
            pelanggan.</p>
    </div>

    @if (session('success'))
    <div
        class="mb-6 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="mb-6 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- FORM TAMBAH REKENING -->
    <div class="bg-white rounded-3xl border border-brand-creamDark p-6 shadow-sm mb-8">
        <h2 class="font-serif text-xl text-brand-brown font-bold mb-4">Tambah Rekening / Metode Baru</h2>
        <form action="{{ route('admin.rekening.simpan') }}" method="POST"
            class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Bank / Metode</label>
                <input type="text" name="nama_bank" required placeholder="Contoh: BCA, Mandiri, DANA"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Nomor Rekening / Akun</label>
                <input type="text" name="nomor_rekening" required placeholder="Contoh: 1280 8890 123"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Atas Nama</label>
                <input type="text" name="atas_nama" required placeholder="Contoh: PT CaterFlow Indonesia"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>
            <button type="submit"
                class="w-full py-2.5 px-4 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-xl transition-colors">
                + Simpan Rekening
            </button>
        </form>
    </div>

    <!-- DAFTAR REKENING -->
    <div class="bg-white rounded-3xl border border-brand-creamDark p-6 shadow-sm">
        <h2 class="font-serif text-xl text-brand-brown font-bold mb-4">Daftar Rekening Aktif</h2>

        <div class="space-y-4">
            @forelse ($daftarRekening as $rekening)
            <div class="p-4 rounded-2xl border border-brand-creamDark bg-brand-cream/30">
                <form action="{{ route('admin.rekening.ubah', $rekening->id) }}" method="POST"
                    class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    @csrf
                    @method('PUT')

                    <div class="md:col-span-3">
                        <label class="block text-[10px] text-brand-muted mb-1">Bank / Metode</label>
                        <input type="text" name="nama_bank" value="{{ $rekening->nama_bank }}" required
                            class="w-full px-3 py-2 rounded-xl border border-brand-creamDark bg-white text-xs font-semibold">
                    </div>

                    <div class="md:col-span-4">
                        <label class="block text-[10px] text-brand-muted mb-1">Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" value="{{ $rekening->nomor_rekening }}" required
                            class="w-full px-3 py-2 rounded-xl border border-brand-creamDark bg-white text-xs">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-[10px] text-brand-muted mb-1">Atas Nama</label>
                        <input type="text" name="atas_nama" value="{{ $rekening->atas_nama }}" required
                            class="w-full px-3 py-2 rounded-xl border border-brand-creamDark bg-white text-xs">
                    </div>

                    <div class="md:col-span-2 flex items-end gap-2 md:pt-5">
                        <button type="submit"
                            class="flex-1 py-2 px-3 bg-brand-brown hover:bg-brand-dark text-white text-xs font-semibold rounded-xl transition-colors">
                            Update
                        </button>
                </form>

                <form action="{{ route('admin.rekening.hapus', $rekening->id) }}" method="POST"
                    onsubmit="return confirm('Hapus rekening ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="Hapus"
                        class="py-2 px-3 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-xl transition-colors">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="text-center py-8 text-xs text-brand-muted">
            Belum ada rekening pembayaran. Tambahkan rekening melalui form di atas.
        </div>
        @endforelse
    </div>
    </div>
</main>
@endsection
