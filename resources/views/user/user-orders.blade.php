@extends('layouts.appUser')

@section('content')
<!-- KONTEN UTAMA RIWAYAT PESANAN -->
<main class="max-w-4xl mx-auto w-full px-6 py-12 flex-1">

    <!-- HEADER SEKSI -->
    <div class="text-center mb-8">
        <span class="text-[10px] font-bold tracking-widest text-brand-terracota uppercase block mb-2">PANTAU DENGAN
            MUDAH</span>
        <h1 class="font-serif text-3xl md:text-5xl text-brand-brown font-normal mb-3">Riwayat Pesanan</h1>
        <p class="text-brand-muted text-xs md:text-sm mb-6">Semua kabar pesanan Anda tersimpan rapi di sini.</p>

        <a href="{{ route('user.orders', ['action' => 'create']) }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-terracota hover:bg-[#A85E38] text-white rounded-xl text-xs font-semibold shadow-md transition-colors">
            <i class="fa-solid fa-plus text-xs"></i> Buat Pesanan Baru
        </a>
    </div>

    <!-- NOTIFIKASI SUKSES -->
    @if(session('success'))
    <div
        class="mb-6 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- FORM BUAT PESANAN BARU -->
    @if(request('action') == 'create')
    <div class="bg-white rounded-3xl border border-brand-creamDark p-6 shadow-sm mb-8">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-brand-creamDark/60">
            <h3 class="font-serif text-xl font-medium text-brand-brown">Form Pemesanan Katering</h3>
            <a href="{{ route('user.orders') }}" class="text-xs font-semibold text-brand-muted hover:text-brand-brown">
                Batal
            </a>
        </div>

        <form action="{{ route('user.orders.store') }}" method="POST" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf

            <div class="md:col-span-6">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Pilih Menu</label>
                <select name="menu_id" required
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
                    @foreach($menus as $menu)
                    <option value="{{ $menu->id }}">
                        {{ $menu->name }} - Rp{{ number_format($menu->price, 0, ',', '.') }}/porsi (Min.
                        {{ $menu->min_portion }} porsi)
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Jumlah Porsi</label>
                <input type="number" name="portion" min="1" value="20" required
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Tanggal Acara</label>
                <input type="date" name="event_date" min="{{ date('Y-m-d') }}" required
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Jam Acara</label>
                <input type="text" name="event_time" required placeholder="Contoh: 11:00 WIB"
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-5">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Alamat Pengiriman / Acara</label>
                <input type="text" name="address" required placeholder="Contoh: Kemang, Jakarta Selatan"
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-4">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Upload Bukti Bayar
                    (Opsional)</label>
                <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full px-3 py-1.5 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-12 flex justify-end mt-2">
                <button type="submit"
                    class="px-6 py-2.5 bg-brand-terracota hover:bg-[#A85E38] text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                    Kirim Pesanan
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- DAFTAR CARD RIWAYAT PESANAN -->
    <div class="space-y-6">

        @forelse($orders as $order)
        <div class="bg-white rounded-3xl border border-brand-creamDark p-6 shadow-sm">
            <!-- Row 1: Nomor Pesanan & Badge Status -->
            <div class="flex items-center justify-between pb-4 border-b border-brand-creamDark/60 mb-5">
                <div>
                    <span class="text-[10px] text-brand-muted block uppercase tracking-wider font-semibold">Nomor
                        pesanan</span>
                    <h3 class="font-bold text-sm md:text-base text-brand-brown">{{ $order->order_code }}</h3>
                </div>

                @if($order->status == 'Pending')
                <span class="px-4 py-1.5 rounded-full text-xs font-semibold bg-[#FDF3E7] text-[#D9822B]">Pending</span>
                @elseif($order->status == 'DP')
                <span class="px-4 py-1.5 rounded-full text-xs font-semibold bg-[#EBF3FA] text-[#2980B9]">DP</span>
                @elseif($order->status == 'Lunas')
                <span class="px-4 py-1.5 rounded-full text-xs font-semibold bg-[#EAFAF1] text-[#27AE60]">Lunas</span>
                @elseif($order->status == 'Ditolak')
                <span class="px-4 py-1.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">Ditolak</span>
                @else
                <span class="px-4 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Selesai</span>
                @endif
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
                        <span class="text-xs font-bold text-brand-brown">
                            {{ \Carbon\Carbon::parse($order->event_date)->format('d M Y') }} • {{ $order->event_time }}
                        </span>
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
                        <span class="text-xs font-bold text-brand-brown">{{ $order->order_items }}</span>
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
                        <span class="text-xs font-bold text-brand-brown">
                            Rp{{ number_format($order->total_price + $order->shipping_cost, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- ALASAN PENOLAKAN ADMIN (JIKA STATUS DITOLAK) -->
            @if($order->status == 'Ditolak' && $order->rejection_reason)
            <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-800">
                <span class="font-bold block text-[11px] uppercase tracking-wider text-rose-700 mb-1">
                    Alasan Pesanan Ditolak
                </span>
                <p class="font-medium">{{ $order->rejection_reason }}</p>
            </div>
            @endif

            <!-- RIWAYAT TANYA JAWAB & BALASAN ADMIN -->
            @if($order->inquiries->count() > 0)
            <div class="mt-4 pt-4 border-t border-brand-creamDark/60 space-y-3">
                @foreach($order->inquiries as $inq)
                <div class="bg-[#FAF6F0] rounded-2xl p-4 border border-brand-creamDark/70 text-xs space-y-2.5">
                    <div>
                        <span class="text-[10px] font-bold text-brand-muted uppercase">Pertanyaan Anda •
                            {{ $inq->created_at->diffForHumans() }}</span>
                        <p class="text-brand-brown font-medium mt-0.5">{{ $inq->question }}</p>
                    </div>

                    @if($inq->reply)
                    <div class="bg-white rounded-xl p-3 border-l-4 border-brand-terracota shadow-xs">
                        <span class="text-[10px] font-bold text-brand-terracota uppercase block">Balasan Admin
                            CaterFlow</span>
                        <p class="text-brand-dark mt-0.5">{{ $inq->reply }}</p>
                    </div>
                    @else
                    <div class="text-[11px] italic text-amber-700 flex items-center gap-1.5">
                        <i class="fa-regular fa-clock"></i> Menunggu balasan admin...
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            <!-- FORM TULIS PERTANYAAN -->
            <div id="inquire-box-{{ $order->id }}" class="hidden mt-4 pt-4 border-t border-brand-creamDark/60">
                <form action="{{ route('user.orders.inquire', $order->id) }}" method="POST"
                    class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <textarea name="question" rows="2" required
                        placeholder="Tulis pertanyaan Anda terkait pesanan {{ $order->order_code }}..."
                        class="flex-1 p-3 rounded-2xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota resize-none"></textarea>
                    <div class="flex sm:flex-col gap-2 justify-end">
                        <button type="submit"
                            class="px-5 py-2.5 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-xl shadow-sm transition-colors">
                            Kirim Pertanyaan
                        </button>
                        <button type="button"
                            onclick="document.getElementById('inquire-box-{{ $order->id }}').classList.add('hidden')"
                            class="px-4 py-2 bg-brand-cream text-brand-muted hover:text-brand-brown text-xs font-semibold rounded-xl">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- FORM BERI RATING & ULASAN -->
            <div id="review-box-{{ $order->id }}" class="hidden mt-4 pt-4 border-t border-brand-creamDark/60">
                <form action="{{ route('user.orders.review', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-brand-brown mb-1">Pilih Rating Bintang</label>
                        <select name="rating"
                            class="w-full sm:w-1/3 p-2.5 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
                            <option value="5">★★★★★ (Sangat Puas)</option>
                            <option value="4">★★★★☆ (Puas)</option>
                            <option value="3">★★★☆☆ (Cukup)</option>
                            <option value="2">★★☆☆☆ (Kurang)</option>
                            <option value="1">★☆☆☆☆ (Buruk)</option>
                        </select>
                    </div>
                    <div>
                        <textarea name="comment" rows="2" required
                            placeholder="Tulis ulasan atau testimoni Anda mengenai layanan katering kami..."
                            class="w-full p-3 rounded-2xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota resize-none"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="submit"
                            class="px-5 py-2.5 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-xl shadow-sm transition-colors">
                            Kirim Ulasan
                        </button>
                        <button type="button"
                            onclick="document.getElementById('review-box-{{ $order->id }}').classList.add('hidden')"
                            class="px-4 py-2 bg-brand-cream text-brand-muted hover:text-brand-brown text-xs font-semibold rounded-xl">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Row 3: Action Button Kanan -->
            <div class="flex justify-end pt-4 gap-2">
                @if($order->status == 'Selesai' || $order->status == 'Lunas')
                <button type="button"
                    onclick="document.getElementById('review-box-{{ $order->id }}').classList.toggle('hidden')"
                    class="px-5 py-2.5 bg-white border border-brand-creamDark hover:border-amber-400 text-brand-brown rounded-2xl text-xs font-semibold transition-all flex items-center gap-2 shadow-sm">
                    Beri Rating & Ulasan
                    <span class="text-amber-400 tracking-tighter text-xs">★★★★★</span>
                </button>
                @else
                <button type="button"
                    onclick="document.getElementById('inquire-box-{{ $order->id }}').classList.toggle('hidden')"
                    class="px-5 py-2.5 bg-[#FAF3EC] border border-[#F2DFCE] text-[#A6613B] hover:bg-brand-terracota hover:text-white rounded-2xl text-xs font-semibold transition-all flex items-center gap-2">
                    Pesanan belum dikirim? Tanyakan <i class="fa-regular fa-comment-dots text-sm"></i>
                </button>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-3xl border border-brand-creamDark p-10 text-center shadow-sm">
            <p class="text-xs text-brand-muted">Anda belum memiliki riwayat pesanan. Klik <strong>+ Buat Pesanan
                    Baru</strong> di atas untuk mulai memesan.</p>
        </div>
        @endforelse

    </div>

</main>
@endsection
