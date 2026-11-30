<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();

        // Jika ada pencarian nama menu
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Jika ada filter kategori
        if ($request->filled('category') && $request->category != 'Semua') {
            $query->where('category', $request->category);
        }

        $menus = $query->orderByDesc('id')->get();

        return view('user.user-menu', compact('menus'));
    }

    public function orders()
    {
        return view('user.user-orders');
    }

    public function checkout()
    {
        return view('user.user-checkout');
    }
}