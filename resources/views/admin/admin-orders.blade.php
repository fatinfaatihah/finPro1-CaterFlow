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
            <button type="button"
                class="w-9 h-9 rounded-full bg-white border border-brand-creamDark flex items-center justify-center text-brand-brown hover:bg-brand-cream transition-colors">
                <i class="fa-regular fa-bell text-sm"></i>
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
        <p class="text-brand-muted text-xs md:text-sm">Kelola pembayaran, jadwal, dan detail pesanan pelanggan.</p>
    </div>

    <!-- NOTIFIKASI SUKSES -->
    @if(session('success'))
    <div
        class="mb-6 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- FORM EDIT PESANAN (MUNCUL SAAT KLIK TOMBOL EDIT) -->
    @if($editOrder)
    <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm mb-6">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-brand-creamDark/60">
            <h3 class="font-serif text-xl font-medium text-brand-brown">
                Edit Pesanan {{ $editOrder->order_code }} ({{ $editOrder->customer_name }})
            </h3>
            <a href="{{ route('admin.orders') }}" class="text-xs font-semibold text-brand-muted hover:text-brand-brown">
                Batal
            </a>
        </div>

        <form action="{{ route('admin.orders.update', $editOrder->id) }}" method="POST"
            class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            @method('PUT')

            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Status Pesanan</label>
                <select id="edit-order-status" name="status" required onchange="toggleRejectionReasonField()"
                    class="w-full px-3 py-2 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
                    <option value="Pending" @if(old('status', $editOrder->status) == 'Pending') selected @endif>Pending
                    </option>
                    <option value="DP" @if(old('status', $editOrder->status) == 'DP') selected @endif>DP</option>
                    <option value="Lunas" @if(old('status', $editOrder->status) == 'Lunas') selected @endif>Lunas
                    </option>
                    <option value="Selesai" @if(old('status', $editOrder->status) == 'Selesai') selected @endif>Selesai
                    </option>
                    <option value="Ditolak" @if(old('status', $editOrder->status) == 'Ditolak') selected @endif>Ditolak
                    </option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Ongkir (Rp)</label>
                <input type="number" name="shipping_cost" min="0"
                    value="{{ old('shipping_cost', $editOrder->shipping_cost) }}"
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Tanggal Acara</label>
                <input type="date" name="event_date" required value="{{ old('event_date', $editOrder->event_date) }}" readonly
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Jam Acara</label>
                <input type="text" name="event_time" required value="{{ old('event_time', $editOrder->event_time) }}" readonly
                    placeholder="11:00 WIB"
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                    class="w-full py-2 bg-brand-terracota hover:bg-[#A85E38] text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                    Simpan Perubahan
                </button>
            </div>

            <!-- INPUT ALASAN DITOLAK (MUNCUL SAAT STATUS = DITOLAK) -->
            <div id="rejection-reason-wrapper"
                class="md:col-span-12 {{ old('status', $editOrder->status) == 'Ditolak' ? '' : 'hidden' }}">
                <label class="block text-[11px] font-semibold text-rose-700 mb-1.5">Alasan Ditolak</label>
                <input type="text" id="rejection-reason-input" name="rejection_reason"
                    value="{{ old('rejection_reason', $editOrder->rejection_reason) }}"
                    placeholder="Contoh: Pesanan tidak valid / bukti pembayaran tidak sesuai / kuota penuh"
                    class="w-full px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50/40 text-xs focus:outline-none focus:border-rose-400">
                @error('rejection_reason')
                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </form>
    </div>

    <script>
        function toggleRejectionReasonField() {
            const statusSelect = document.getElementById('edit-order-status');
            const wrapper = document.getElementById('rejection-reason-wrapper');
            const input = document.getElementById('rejection-reason-input');
            if (!statusSelect || !wrapper) return;

            if (statusSelect.value === 'Ditolak') {
                wrapper.classList.remove('hidden');
                if (input) input.required = true;
            } else {
                wrapper.classList.add('hidden');
                if (input) input.required = false;
            }
        }

        document.addEventListener('DOMContentLoaded', toggleRejectionReasonField);

    </script>
    @endif

    <!-- FILTER TAB STATUS -->
    <div class="flex flex-wrap items-center gap-2 mb-6">
        <a href="{{ route('admin.orders') }}"
            class="px-4 py-1.5 rounded-full text-xs flex items-center gap-2 transition-colors @if($status == '') bg-brand-brown text-white font-semibold shadow-sm @else bg-white border border-brand-creamDark text-brand-dark font-medium hover:bg-brand-cream @endif">
            Semua <span
                class="px-1.5 py-0.2 rounded-full text-[10px] font-bold @if($status == '') bg-white text-brand-brown @else bg-brand-cream text-brand-muted @endif">{{ $countAll }}</span>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'Pending']) }}"
            class="px-4 py-1.5 rounded-full text-xs flex items-center gap-1.5 transition-colors @if($status == 'Pending') bg-brand-brown text-white font-semibold shadow-sm @else bg-white border border-brand-creamDark text-brand-dark font-medium hover:bg-brand-cream @endif">
            Pending <span
                class="px-1.5 py-0.2 rounded-full text-[10px] @if($status == 'Pending') bg-white text-brand-brown font-bold @else bg-brand-cream text-brand-muted @endif">{{ $countPending }}</span>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'DP']) }}"
            class="px-4 py-1.5 rounded-full text-xs flex items-center gap-1.5 transition-colors @if($status == 'DP') bg-brand-brown text-white font-semibold shadow-sm @else bg-white border border-brand-creamDark text-brand-dark font-medium hover:bg-brand-cream @endif">
            DP <span
                class="px-1.5 py-0.2 rounded-full text-[10px] @if($status == 'DP') bg-white text-brand-brown font-bold @else bg-brand-cream text-brand-muted @endif">{{ $countDp }}</span>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'Lunas']) }}"
            class="px-4 py-1.5 rounded-full text-xs flex items-center gap-1.5 transition-colors @if($status == 'Lunas') bg-brand-brown text-white font-semibold shadow-sm @else bg-white border border-brand-creamDark text-brand-dark font-medium hover:bg-brand-cream @endif">
            Lunas <span
                class="px-1.5 py-0.2 rounded-full text-[10px] @if($status == 'Lunas') bg-white text-brand-brown font-bold @else bg-brand-cream text-brand-muted @endif">{{ $countLunas }}</span>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'Selesai']) }}"
            class="px-4 py-1.5 rounded-full text-xs flex items-center gap-1.5 transition-colors @if($status == 'Selesai') bg-brand-brown text-white font-semibold shadow-sm @else bg-white border border-brand-creamDark text-brand-dark font-medium hover:bg-brand-cream @endif">
            Selesai <span
                class="px-1.5 py-0.2 rounded-full text-[10px] @if($status == 'Selesai') bg-white text-brand-brown font-bold @else bg-brand-cream text-brand-muted @endif">{{ $countSelesai }}</span>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'Ditolak']) }}"
            class="px-4 py-1.5 rounded-full text-xs flex items-center gap-1.5 transition-colors @if($status == 'Ditolak') bg-brand-brown text-white font-semibold shadow-sm @else bg-white border border-brand-creamDark text-brand-dark font-medium hover:bg-brand-cream @endif">
            Ditolak <span
                class="px-1.5 py-0.2 rounded-full text-[10px] @if($status == 'Ditolak') bg-white text-brand-brown font-bold @else bg-brand-cream text-brand-muted @endif">{{ $countDitolak ?? 0 }}</span>
        </a>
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

                    @forelse($orders as $order)
                    <tr class="hover:bg-brand-cream/40 transition-colors">
                        <td class="py-4 px-6 font-bold text-brand-brown">{{ $order->order_code }}</td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-brand-brown">{{ $order->customer_name }}</div>
                            <div class="text-[10px] text-brand-muted">{{ $order->address }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-brand-brown">
                                {{ \Carbon\Carbon::parse($order->event_date)->format('d M Y') }}</div>
                            <div class="text-[10px] text-brand-muted">{{ $order->event_time }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-brand-brown">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}</div>
                            @if($order->shipping_cost > 0)
                            <div class="text-[9px] text-brand-muted">+ ongkir
                                Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            @if($order->status == 'Pending')
                            <span
                                class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FDF3E7] text-[#D9822B]">Pending</span>
                            @elseif($order->status == 'DP')
                            <span
                                class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[#EBF3FA] text-[#2980B9]">DP</span>
                            @elseif($order->status == 'Lunas')
                            <span
                                class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[#EAFAF1] text-[#27AE60]">Lunas</span>
                            @elseif($order->status == 'Ditolak')
                            <span
                                class="px-3 py-1 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-700">Ditolak</span>
                            @if($order->rejection_reason)
                            <div class="text-[10px] text-rose-600 mt-1 max-w-[200px]">
                                Alasan: {{ $order->rejection_reason }}
                            </div>
                            @endif
                            @else
                            <span
                                class="px-3 py-1 rounded-full text-[11px] font-semibold bg-gray-200 text-gray-700">Selesai</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            @if($order->payment_proof)
                            <a href="{{ asset($order->payment_proof) }}" target="_blank"
                                class="inline-flex items-center gap-1.5 text-brand-terracota hover:underline text-[11px]">
                                <i class="fa-solid fa-download text-[10px]"></i> {{ basename($order->payment_proof) }}
                            </a>
                            @else
                            <span class="text-[11px] text-brand-muted italic">Belum diunggah</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <a href="{{ route('admin.orders', ['action' => 'edit', 'id' => $order->id]) }}"
                                class="px-3 py-1 rounded-lg border border-brand-creamDark text-brand-brown hover:bg-brand-terracota hover:text-white transition-colors text-xs inline-flex items-center gap-1">
                                <i class="fa-regular fa-pen-to-square text-[11px]"></i> Edit
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 px-6 text-center text-xs text-brand-muted">
                            Belum ada data pesanan pada kategori ini.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</main>
@endsection
