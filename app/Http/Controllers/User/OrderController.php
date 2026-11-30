<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('inquiries')
               ->where('user_id', Auth::id())
               ->orderByDesc('id')
               ->get();

        $menus = Menu::where('status', 'Tersedia')->get();

        return view('user.user-orders', compact('orders', 'menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id'       => 'required|exists:menus,id',
            'portion'       => 'required|integer|min:1',
            'address'       => 'required|string|max:255',
            'event_date'    => 'required|date',
            'event_time'    => 'required|string|max:50',
            'payment_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);
        $totalPrice = $menu->price * $validated['portion'];

        // Upload bukti bayar jika ada
        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = 'storage/' . $request->file('payment_proof')->store('payment-proofs', 'public');
        }

        // Buat nomor pesanan otomatis (contoh: CF-1001)
        $nextNumber = 1000 + Order::count() + 1;

        Order::create([
            'user_id'       => Auth::id(),
            'order_code'    => 'CF-' . $nextNumber,
            'customer_name' => Auth::user()->name,
            'order_items'   => $menu->name . ' - ' . $validated['portion'] . ' porsi',
            'address'       => $validated['address'],
            'event_date'    => $validated['event_date'],
            'event_time'    => $validated['event_time'],
            'total_price'   => $totalPrice,
            'shipping_cost' => 0,
            'status'        => 'Pending',
            'payment_proof' => $proofPath,
        ]);

        return redirect()->route('user.orders')->with('success', 'Pesanan berhasil dibuat! Silakan tunggu konfirmasi admin.');
    }
}