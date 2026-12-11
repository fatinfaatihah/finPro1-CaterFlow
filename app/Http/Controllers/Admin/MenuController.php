<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MenuController extends Controller
{
    public function tampil(Request $request)
    {
        $search = trim($request->query('search', ''));
        $category = $request->query('category', '');
        $action = $request->query('action', '');
        $editMenu = ($action === 'edit' && $request->filled('id'))
            ? Menu::find($request->query('id'))
            : null;

        $query = Menu::query();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $menus = $query->latest()->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.admin-menu', compact('menus', 'search', 'category', 'action', 'editMenu'));
    }

    public function store(Request $request)
    {
        $dataValid = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string',
            'price'       => 'required|numeric|min:1',
            'min_portion' => 'required|integer|min:1',
            'status'      => 'required|in:Tersedia,Habis',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $dataValid['image'] = 'storage/' . $request->file('image')->store('menus', 'public');
        }

        Menu::create($dataValid);

        return redirect()->route('admin.menu')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string',
            'price'       => 'required|numeric|min:1',
            'min_portion' => 'required|integer|min:1',
            'status'      => 'required|in:Tersedia,Habis',
            'image'       => 'nullable|image|max:2048',
        ]);

        // Jika admin memilih file foto baru, simpan & ganti foto lama
        if ($request->hasFile('image')) {
            $validated['image'] = 'storage/' . $request->file('image')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menu')->with('success', 'Menu & foto berhasil diperbarui!');
    }

    // 1. Export ke Excel (CSV)
    public function exportExcel()
    {
        $fileName = 'daftar-menu-caterflow-' . date('Y-m-d') . '.csv';
        $menus = Menu::all();

        $headers = [
            "Content-type"        => "text/csv",
            // Ubah 'attachment' menjadi 'inline' agar langsung dibuka oleh aplikasi spreadsheet/Excel
            "Content-Disposition" => "inline; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($menus) {
            $file = fopen('php://output', 'w');

            // Header kolom CSV
            fputcsv($file, ['ID Menu', 'Nama Menu', 'Kategori', 'Harga (Rp)', 'Min Porsi', 'Status']);

            // Baris data menu
            foreach ($menus as $menu) {
                fputcsv($file, [
                    'MENU-' . str_pad($menu->id, 3, '0', STR_PAD_LEFT),
                    $menu->name,
                    $menu->category ?? 'Umum',
                    $menu->price,
                    $menu->min_portion,
                    $menu->status
                ]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    // 2. Export ke PDF (Menggunakan tampilan khusus cetak)
    public function exportPdf()
    {
        $menus = Menu::all();
        // Mengarahkan ke view khusus cetak PDF yang bersih dari sidebar admin
        return view('admin.menu-pdf', compact('menus'));
    }

    // Fungsi untuk menghapus menu dari database
    public function destroy(Menu $menu)
    {
        // Hapus file gambar jika ada di storage
        if ($menu->image && file_exists(public_path($menu->image))) {
            unlink(public_path($menu->image));
        }

        $menu->delete();

        return redirect()->route('admin.menu')->with('success', 'Menu berhasil dihapus!');
    }
}