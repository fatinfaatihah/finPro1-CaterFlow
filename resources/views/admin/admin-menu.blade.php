@extends ('layouts.app')

@section ('content')
<!-- KONTEN UTAMA ADMIN -->
<main class="ml-64 flex-1 p-8">

    <!-- TOPBAR HEADER -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <small class="text-[11px] text-brand-muted">Panel Admin</small>
            <h2 class="font-bold text-xs text-brand-brown">Kelola Menu</h2>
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

    <!-- JUDUL SEKSI & TOMBOL ACTION -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
        <div>
            <span class="text-[10px] font-bold tracking-widest text-brand-terracota uppercase block mb-1">MANAJEMEN
                PRODUK</span>
            <h1 class="font-serif text-3xl md:text-4xl text-brand-brown font-normal mb-1">Kelola Menu</h1>
            <p class="text-brand-muted text-xs md:text-sm">Kelola menu, harga, serta ketersediaan produk catering Anda.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.menu', ['action' => 'create']) }}"
                class="px-5 py-2.5 bg-brand-terracota hover:bg-[#A85E38] text-white rounded-xl text-xs font-semibold shadow-md flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Produk
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI SUKSES -->
    @if(session('success'))
    <div
        class="mb-6 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- FORM TAMBAH PRODUK -->
    @if(request('action') === 'create')
    <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm mb-6">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-brand-creamDark/60">
            <h3 class="font-serif text-xl font-medium text-brand-brown">Tambah Produk Baru</h3>
            <a href="{{ route('admin.menu') }}" class="text-xs font-semibold text-brand-muted hover:text-brand-brown">
                Batal
            </a>
        </div>

        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf

            <div class="md:col-span-4">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Nama Menu</label>
                <input type="text" name="name" required placeholder="Contoh: Nasi Box Nusantara"
                    class="w-full px-4 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Kategori</label>
                <select name="category" required
                    class="w-full px-3 py-2 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
                    <option value="nasi-box">Nasi Box</option>
                    <option value="prasmanan">Prasmanan</option>
                    <option value="snack-box">Snack Box</option>
                    <option value="dessert">Dessert</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Harga (Rp)</label>
                <input type="number" name="price" min="1" required placeholder="45000"
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Min. Porsi</label>
                <input type="number" name="min_portion" min="1" value="20" required
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Status</label>
                <select name="status" required
                    class="w-full px-3 py-2 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Habis">Habis</option>
                </select>
            </div>

            <div class="md:col-span-10">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Foto Menu (Opsional)</label>
                <input type="file" name="image" accept="image/*"
                    class="w-full px-3.5 py-1.5 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                    class="w-full py-2 bg-brand-terracota hover:bg-[#A85E38] text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- FORM EDIT PRODUK -->
    @if(request('action') === 'edit' && request('id'))
    @php
    $editMenu = \App\Models\Menu::find(request('id'));
    @endphp

    @if($editMenu)
    <div class="bg-white rounded-2xl border border-brand-creamDark p-6 shadow-sm mb-6">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-brand-creamDark/60">
            <h3 class="font-serif text-xl font-medium text-brand-brown">Edit Produk: {{ $editMenu->name }}</h3>
            <a href="{{ route('admin.menu') }}" class="text-xs font-semibold text-brand-muted hover:text-brand-brown">
                Batal
            </a>
        </div>

        <form action="{{ route('admin.menu.update', $editMenu->id) }}" method="POST" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            @method('PUT')

            <div class="md:col-span-4">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $editMenu->name) }}" required
                    class="w-full px-4 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Kategori</label>
                <select name="category" required
                    class="w-full px-3 py-2 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
                    <option value="nasi-box" {{ $editMenu->category === 'nasi-box' ? 'selected' : '' }}>Nasi Box
                    </option>
                    <option value="prasmanan" {{ $editMenu->category === 'prasmanan' ? 'selected' : '' }}>Prasmanan
                    </option>
                    <option value="snack-box" {{ $editMenu->category === 'snack-box' ? 'selected' : '' }}>Snack Box
                    </option>
                    <option value="dessert" {{ $editMenu->category === 'dessert' ? 'selected' : '' }}>Dessert</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Harga (Rp)</label>
                <input type="number" name="price" min="1" value="{{ old('price', $editMenu->price) }}" required
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Min. Porsi</label>
                <input type="number" name="min_portion" min="1" value="{{ old('min_portion', $editMenu->min_portion) }}"
                    required
                    class="w-full px-3.5 py-2 rounded-xl border border-brand-creamDark text-xs focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Status</label>
                <select name="status" required
                    class="w-full px-3 py-2 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
                    <option value="Tersedia" {{ $editMenu->status === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Habis" {{ $editMenu->status === 'Habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>

            <div class="md:col-span-10">
                <label class="block text-[11px] font-semibold text-brand-brown mb-1.5">Ganti Foto (Opsional)</label>
                <input type="file" name="image" accept="image/*"
                    class="w-full px-3.5 py-1.5 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota">
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                    class="w-full py-2 bg-brand-terracota hover:bg-[#A85E38] text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
    @endif
    @endif

    <!-- FILTER & SEARCH BAR -->
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
        <form action="{{ route('admin.menu') }}" method="GET"
            class="flex items-center gap-3 w-full md:w-auto flex-1 max-w-lg">
            <!-- Search Input -->
            <div class="relative flex-1">
                <i
                    class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama menu..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl border border-brand-creamDark text-xs bg-white focus:outline-none focus:border-brand-terracota transition-colors">
            </div>
            <!-- Dropdown Kategori -->
            <div class="relative min-w-[140px]">
                <select name="category" onchange="this.form.submit()"
                    class="w-full pl-8 pr-8 py-2 rounded-xl border border-brand-creamDark text-xs bg-white text-brand-dark focus:outline-none focus:border-brand-terracota transition-colors appearance-none">
                    <option value="">Semua Kategori</option>
                    <option value="nasi-box" {{ $category === 'nasi-box' ? 'selected' : '' }}>Nasi Box</option>
                    <option value="prasmanan" {{ $category === 'prasmanan' ? 'selected' : '' }}>Prasmanan</option>
                    <option value="snack-box" {{ $category === 'snack-box' ? 'selected' : '' }}>Snack Box</option>
                    <option value="dessert" {{ $category === 'dessert' ? 'selected' : '' }}>Dessert</option>
                </select>
                <i class="fa-solid fa-sliders absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <i
                    class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-[10px]"></i>
            </div>

            @if($search !== '' || $category !== '')
            <a href="{{ route('admin.menu') }}"
                class="px-3 py-2 rounded-xl border border-brand-creamDark bg-white text-xs text-brand-muted hover:text-brand-brown">
                Reset
            </a>
            @endif
        </form>

        <!-- Export Buttons -->
        <div class="flex items-center gap-2 w-full md:w-auto justify-end">
            <a href="{{ route('admin.menu.excel') }}" target="_blank"
                class="px-3.5 py-2 bg-white border border-brand-creamDark text-brand-brown hover:bg-brand-cream rounded-xl text-xs font-medium flex items-center gap-1.5 shadow-sm transition-colors">
                <i class="fa-solid fa-download text-[10px]"></i> Excel / CSV
            </a>

            <a href="{{ route('admin.menu.pdf') }}" target="_blank"
                class="px-3.5 py-2 bg-white border border-brand-creamDark text-brand-brown hover:bg-brand-cream rounded-xl text-xs font-medium flex items-center gap-1.5 shadow-sm transition-colors">
                <i class="fa-solid fa-download text-[10px]"></i> PDF
            </a>
        </div>
    </div>

    <!-- TABEL DAFTAR MENU -->
    <div class="bg-white rounded-2xl border border-brand-creamDark overflow-hidden shadow-sm">
        <!-- Header Info Tabel -->
        <div class="p-4 px-6 border-b border-brand-creamDark/60 flex items-center justify-between text-xs">
            <div>
                <span class="font-bold text-brand-brown">Daftar Menu</span>
                <span class="text-[10px] text-brand-muted block">{{ $menus->total() }} produk ditampilkan</span>
            </div>
            <span class="text-[10px] text-gray-400">Terakhir diperbarui hari ini</span>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-[#FAF6F0] border-b border-brand-creamDark text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3 px-6">MENU</th>
                        <th class="py-3 px-6 text-center">KATEGORI</th>
                        <th class="py-3 px-6">HARGA</th>
                        <th class="py-3 px-6">KRITERIA</th>
                        <th class="py-3 px-6 text-center">STATUS</th>
                        <th class="py-3 px-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-creamDark/40 text-xs">

                    @forelse($menus as $menu)
                    <tr class="hover:bg-brand-cream/30 transition-colors">
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset($menu->image ?? 'assets/images/menu-1.jpg') }}"
                                    alt="{{ $menu->name }}"
                                    class="w-10 h-10 rounded-lg object-cover border border-brand-creamDark">
                                <div>
                                    <div class="font-bold text-brand-brown">{{ $menu->name }}</div>
                                    <div class="text-[9px] text-gray-400">ID:
                                        MENU-{{ str_pad($menu->id, 3, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 text-center">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-medium bg-[#FDEFE8] text-[#C07047]">
                                {{ ucwords(str_replace('-', ' ', $menu->category)) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 font-bold text-brand-brown">Rp
                            {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-6 text-gray-500">Min. {{ $menu->min_portion }} porsi</td>
                        <td class="py-3.5 px-6 text-center">
                            @if($menu->status === 'Tersedia')
                            <span
                                class="px-3 py-1 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200">●
                                Tersedia</span>
                            @else
                            <span
                                class="px-3 py-1 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-600 border border-rose-200">●
                                Habis</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-6 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <!-- Tombol Edit -->
                                <a href="{{ route('admin.menu', ['action' => 'edit', 'id' => $menu->id]) }}"
                                    class="w-7 h-7 rounded-lg border border-brand-creamDark text-gray-600 hover:bg-brand-cream transition-colors flex items-center justify-center"
                                    title="Edit Menu">
                                    <i class="fa-regular fa-pen-to-square text-[11px]"></i>
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('admin.menu.delete', $menu->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus menu ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-7 h-7 rounded-lg border border-brand-creamDark text-rose-500 hover:bg-rose-50 transition-colors flex items-center justify-center"
                                        title="Hapus Menu">
                                        <i class="fa-regular fa-trash-can text-[11px]"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 px-6 text-center text-xs text-brand-muted">
                            Belum ada data menu. Klik tombol <strong>+ Tambah Produk</strong> untuk menambahkan menu
                            baru.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Footer Pagination -->
        <div class="p-4 px-6 border-t border-brand-creamDark/60 text-xs text-brand-muted">
            {{ $menus->links() }}
        </div>
    </div>

</main>
@endsection
