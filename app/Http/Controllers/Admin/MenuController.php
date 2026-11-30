<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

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
}