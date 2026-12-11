@extends('layouts.appUser')

@section('content')

<!-- KONTEN UTAMA CHECKOUT -->
<main class="max-w-6xl mx-auto w-full px-6 py-10 flex-1">

    <!-- HEADER SEKSI -->
    <div class="text-center mb-8">
        <span class="text-[10px] font-bold tracking-widest text-brand-terracota uppercase block mb-1">SELESAIKAN
            PESANAN</span>
        <h1 class="font-serif text-3xl md:text-5xl text-brand-brown font-normal">Keranjang & Checkout</h1>
    </div>

    <!-- STEP PROGRESS INDICATOR -->
    <div class="max-w-xl mx-auto mb-10 relative">
        <div class="absolute top-1/2 left-0 right-0 -translate-y-1/2 h-0.5 bg-brand-creamDark z-0"></div>

        <div class="relative z-10 flex justify-between">
            <!-- Step 1 Indicator -->
            <div class="flex flex-col items-center">
                <div id="circle-step-1"
                    class="w-9 h-9 rounded-full bg-brand-terracota text-white flex items-center justify-center font-bold text-xs shadow-sm transition-all">
                    1
                </div>
                <span id="text-step-1" class="text-[10px] font-semibold text-brand-brown mt-1.5">Keranjang</span>
            </div>

            <!-- Step 2 Indicator -->
            <div class="flex flex-col items-center">
                <div id="circle-step-2"
                    class="w-9 h-9 rounded-full bg-brand-creamDark text-brand-muted flex items-center justify-center font-bold text-xs transition-all">
                    2
                </div>
                <span id="text-step-2" class="text-[10px] font-medium text-brand-muted mt-1.5">Data Penerima</span>
            </div>

            <!-- Step 3 Indicator -->
            <div class="flex flex-col items-center">
                <div id="circle-step-3"
                    class="w-9 h-9 rounded-full bg-brand-creamDark text-brand-muted flex items-center justify-center font-bold text-xs transition-all">
                    3
                </div>
                <span id="text-step-3" class="text-[10px] font-medium text-brand-muted mt-1.5">Pembayaran</span>
            </div>
        </div>
    </div>

    @if ($errors->any())
    <div class="mb-6 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @php
    $grandTotal = 0;
    @endphp

    <!-- FORM UTAMA CHECKOUT -->
    <form id="checkout-form" action="{{ route('cart.checkout') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- MAIN GRID CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- SECTION KIRI: MULTI-STEP CONTENT -->
            <div class="lg:col-span-8">

                <!-- ================= TAHAP 1: KERANJANG ================= -->
                <div id="step-1-content"
                    class="bg-white rounded-3xl border border-brand-creamDark p-6 shadow-sm space-y-4">
                    @forelse($cart as $id => $item)
                    @php
                    $subtotalItem = $item['price'] * $item['quantity'];
                    $grandTotal += $subtotalItem;
                    @endphp

                    <div class="cart-item-row flex flex-col sm:flex-row items-center justify-between gap-4 py-3 border-b border-brand-creamDark/60 last:border-b-0"
                        data-id="{{ $id }}" data-price="{{ $item['price'] }}" data-min="{{ $item['quantity'] }}">

                        <input type="hidden" name="quantities[{{ $id }}]" class="qty-input"
                            value="{{ $item['quantity'] }}">

                        <!-- Info Menu -->
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}"
                                class="w-20 h-20 rounded-2xl object-cover border border-brand-creamDark shrink-0">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-brand-brown">{{ $item['name'] }}</h3>
                                <p class="text-xs text-brand-muted">
                                    Rp{{ number_format($item['price'], 0, ',', '.') }} / porsi
                                </p>
                            </div>
                        </div>

                        <!-- Counter, Total & Tombol Hapus -->
                        <div class="flex items-center gap-4 sm:gap-5 justify-between w-full sm:w-auto">
                            <div
                                class="flex items-center border border-brand-creamDark rounded-xl px-2 py-1 bg-brand-cream/40">
                                <button type="button" onclick="updateRowQty(this, -1); syncQtyInput(this)"
                                    class="w-7 h-7 flex items-center justify-center text-brand-brown hover:bg-brand-creamDark rounded-lg transition-colors font-bold text-sm">-</button>
                                <span
                                    class="qty-val w-8 text-center font-bold text-xs text-brand-brown">{{ $item['quantity'] }}</span>
                                <button type="button" onclick="updateRowQty(this, 1); syncQtyInput(this)"
                                    class="w-7 h-7 flex items-center justify-center text-brand-brown hover:bg-brand-creamDark rounded-lg transition-colors font-bold text-sm">+</button>
                            </div>

                            <span class="item-total font-bold text-sm text-brand-brown min-w-[90px] text-right">
                                Rp{{ number_format($subtotalItem, 0, ',', '.') }}
                            </span>

                            <button type="button" onclick="removeCartItem(this)" title="Hapus dari Keranjang"
                                class="w-8 h-8 rounded-lg flex items-center justify-center text-brand-muted hover:text-rose-600 hover:bg-rose-50 transition-colors">
                                <i class="fa-regular fa-trash-can text-sm"></i>
                            </button>
                        </div>

                    </div>
                    @empty
                    <div class="text-center py-10">
                        <p class="text-sm text-brand-muted mb-4">Keranjang belanja kamu masih kosong.</p>
                        <a href="{{ route('user.dashboard') }}"
                            class="inline-block px-5 py-2.5 bg-brand-terracota text-white text-xs font-semibold rounded-xl">
                            Pilih Menu Sekarang
                        </a>
                    </div>
                    @endforelse
                </div>

                <!-- ================= TAHAP 2: DATA PENERIMA & ACARA ================= -->
                <div id="step-2-content"
                    class="bg-white rounded-3xl border border-brand-creamDark p-6 sm:p-8 shadow-sm hidden">
                    <h2 class="font-serif text-2xl text-brand-brown mb-6">Data Penerima & Acara</h2>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Nama penerima</label>
                                <input type="text" name="customer_name" value="{{ auth()->user()->name }}" required
                                    placeholder="Nama lengkap"
                                    class="w-full px-4 py-3 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Nomor HP</label>
                                <input type="text" name="phone" required placeholder="08xxxxxxxxxx"
                                    class="w-full px-4 py-3 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-brand-brown mb-1.5">Alamat lengkap</label>
                            <textarea name="address" rows="3" required placeholder="Tulis alamat dan patokan lokasi"
                                class="w-full px-4 py-3 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors resize-none"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Tanggal acara</label>
                                <input type="date" name="event_date" id="event_date" min="{{ date('Y-m-d') }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-brand-creamDark text-xs bg-white text-brand-dark focus:outline-none focus:border-brand-terracota transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-brown mb-1.5">Jam acara</label>
                                <input type="time" name="event_time" required
                                    class="w-full px-4 py-3 rounded-xl border border-brand-creamDark text-xs bg-white text-brand-dark focus:outline-none focus:border-brand-terracota transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-brand-brown mb-1.5">Catatan</label>
                            <textarea name="notes" rows="3"
                                placeholder="Contoh: tanpa sambal, letakkan di meja penerima..."
                                class="w-full px-4 py-3 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- ================= TAHAP 3: PEMBAYARAN ================= -->
                <div id="step-3-content"
                    class="bg-white rounded-3xl border border-brand-creamDark p-6 sm:p-8 shadow-sm hidden">
                    <h2 class="font-serif text-2xl text-brand-brown mb-6">Pembayaran</h2>

                    <!-- Box Daftar Rekening Dinamis -->
                    <div class="bg-brand-brown text-white rounded-2xl p-6 mb-6 space-y-4">
                        <span class="text-[10px] text-[#D4B9AC] block">Transfer ke rekening</span>

                        @forelse ($daftarRekening ?? [] as $rekening)
                        <div class="flex items-center gap-4 pb-3 border-b border-white/10 last:border-b-0 last:pb-0">
                            <div
                                class="bg-white px-3 py-1.5 rounded-lg font-bold text-blue-900 text-sm tracking-wider shrink-0">
                                {{ $rekening->nama_bank }}
                            </div>
                            <div>
                                <div class="font-bold text-lg text-white tracking-wide">{{ $rekening->nomor_rekening }}
                                </div>
                                <span class="text-xs text-[#D4B9AC]">a.n. {{ $rekening->atas_nama }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-xs text-[#D4B9AC]">
                            Belum ada rekening pembayaran yang diatur admin.
                        </div>
                        @endforelse

                        <div class="border-t border-white/10 pt-4 flex items-center justify-between text-xs">
                            <span class="text-[#D4B9AC]">Total yang harus dibayar</span>
                            <span id="pay-total" class="font-bold text-white text-base">
                                Rp{{ number_format($grandTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Upload Bukti Pembayaran -->
                    <div onclick="document.getElementById('payment-proof').click()"
                        class="border-2 border-dashed border-brand-creamDark rounded-2xl p-8 text-center bg-brand-cream/30 hover:bg-brand-cream/60 transition-colors cursor-pointer">
                        <input type="file" id="payment-proof" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"
                            required class="hidden" onchange="handleFileUpload(this)">
                        <i id="upload-icon"
                            class="fa-solid fa-arrow-up-from-bracket text-brand-terracota text-2xl mb-2"></i>
                        <h4 id="upload-title" class="text-xs font-bold text-brand-terracota mb-1">Unggah bukti
                            pembayaran
                        </h4>
                        <p id="upload-subtitle" class="text-[10px] text-brand-muted">JPG, PNG, atau PDF · maks. 5 MB</p>
                    </div>
                </div>

            </div>

            <!-- SECTION KANAN: RINGKASAN PESANAN -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-brand-creamDark p-6 shadow-sm sticky top-28">
                <h3 class="font-serif text-xl font-bold text-brand-brown mb-5">Ringkasan Pesanan</h3>

                <div class="space-y-3 pb-4 border-b border-brand-creamDark/60 text-xs">
                    <div class="flex justify-between">
                        <span class="text-brand-muted">Subtotal</span>
                        <span id="subtotal-val" class="font-bold text-brand-brown">
                            Rp{{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-brand-muted">Ongkos kirim</span>
                        <span class="font-bold text-emerald-600">Gratis</span>
                    </div>
                </div>

                <div class="flex justify-between items-center py-4 mb-6">
                    <span class="text-xs text-brand-muted font-medium">Total</span>
                    <span id="total-val" class="font-serif text-2xl font-bold text-brand-brown">
                        Rp{{ number_format($grandTotal, 0, ',', '.') }}
                    </span>
                </div>

                <!-- Dynamic Buttons per Step -->
                <div class="space-y-3">
                    <button type="button" id="btn-step-1" onclick="goToStep(2)"
                        class="w-full py-3.5 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-2xl transition-colors shadow-md flex items-center justify-center gap-2 {{ count($cart) === 0 ? 'opacity-50 pointer-events-none' : '' }}">
                        Lanjut Isi Data <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>

                    <button type="button" id="btn-step-2" onclick="goToStep(3)"
                        class="w-full py-3.5 bg-brand-terracota hover:bg-[#A85E38] text-white font-semibold text-xs rounded-2xl transition-colors shadow-md flex items-center justify-center gap-2 hidden">
                        Lanjut Pembayaran <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>

                    <button type="submit" id="btn-step-3"
                        class="w-full py-3.5 bg-[#E2C3B3] text-white font-semibold text-xs rounded-2xl cursor-not-allowed transition-colors hidden">
                        Kirim Pesanan
                    </button>

                    <button type="button" id="btn-back" onclick="goBack()"
                        class="w-full py-3 bg-brand-cream border border-brand-creamDark hover:bg-brand-creamDark text-brand-brown font-semibold text-xs rounded-2xl transition-colors hidden">
                        Kembali
                    </button>
                </div>

                <p id="info-step-3" class="text-[9px] text-brand-muted text-center mt-3 hidden">
                    Pesanan akan berstatus Pending hingga diverifikasi admin.
                </p>
            </div>

        </div>

    </form>

</main>

<!-- NOTIFIKASI TOAST ALA SHOPEE -->
<div id="cart-toast"
    class="fixed bottom-6 right-6 z-50 bg-brand-brown text-white px-5 py-3.5 rounded-2xl shadow-xl border border-white/10 flex items-center gap-3 transition-all duration-300 opacity-0 translate-y-4 pointer-events-none">
    <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shrink-0">
        <i class="fa-solid fa-check"></i>
    </div>
    <div>
        <div class="text-xs font-bold" id="toast-title">Berhasil masuk keranjang!</div>
        <div class="text-[10px] text-[#D4B9AC]" id="toast-subtitle">Menu ditambahkan ke keranjang belanja</div>
    </div>
</div>

<div id="checkout-config" data-remove-url="{{ route('cart.remove') }}" data-orders-url="{{ url('/user/orders') }}">
</div>
<script src="{{ asset('assets/js/user-checkout.js') }}"></script>
<script>
    function syncQtyInput(btn) {
        const row = btn.closest('.cart-item-row');
        const qtySpan = row.querySelector('.qty-val');
        const qtyInput = row.querySelector('.qty-input');
        if (qtySpan && qtyInput) {
            qtyInput.value = qtySpan.textContent.trim();
        }
    }

</script>
@endsection
