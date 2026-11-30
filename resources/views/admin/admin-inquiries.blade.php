@extends('layouts.app')

@section('content')
<!-- KONTEN UTAMA ADMIN -->
<main class="ml-64 flex-1 p-8">

    <!-- TOPBAR HEADER -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <small class="text-[11px] text-brand-muted">Panel Admin</small>
            <h2 class="font-bold text-xs text-brand-brown">Pertanyaan Masuk</h2>
        </div>
        <div class="flex items-center gap-3">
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

    @if(session('success'))
    <div class="mb-6 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- DAFTAR PERTANYAAN CARDS -->
    <div class="space-y-6">

        @forelse($inquiries as $inq)
        <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-sm uppercase">
                        {{ substr($inq->user->name ?? 'U', 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-brand-brown">{{ $inq->user->name ?? 'Pelanggan' }}</h3>
                        <p class="text-[11px] text-brand-muted">
                            Pesanan {{ $inq->order->order_code ?? '-' }} • {{ $inq->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>

                @if(is_null($inq->reply))
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800">Baru</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-700">Sudah Dibalas</span>
                @endif
            </div>

            <!-- Bubble Pertanyaan -->
            <div class="bg-[#FAF6F0] p-4 rounded-xl text-xs text-brand-dark mb-4 border border-brand-cream/60">
                {{ $inq->question }}
            </div>

            <!-- Tampilkan Balasan jika sudah dijawab, atau Form Balasan jika belum -->
            @if($inq->reply)
            <div class="bg-emerald-50/60 border border-emerald-200 p-4 rounded-xl text-xs text-brand-brown">
                <span class="text-[10px] font-bold text-emerald-700 uppercase block mb-1">Balasan Anda:</span>
                {{ $inq->reply }}
            </div>
            @else
            <form action="{{ route('admin.inquiries.reply', $inq->id) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <textarea name="reply" rows="2" required placeholder="Tulis balasan untuk pelanggan..."
                    class="flex-1 p-3 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors resize-none"></textarea>
                <button type="submit"
                    class="px-6 py-3 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-xl shadow-md transition-colors self-end sm:self-auto h-fit">
                    Kirim Balasan
                </button>
            </form>
            @endif
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-brand-creamDark p-10 text-center shadow-sm">
            <p class="text-xs text-brand-muted">Belum ada pertanyaan masuk dari pelanggan.</p>
        </div>
        @endforelse

    </div>

</main>
@endsection