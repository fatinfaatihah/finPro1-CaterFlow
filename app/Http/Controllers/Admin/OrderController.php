<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', '');
        $editOrder = null;

        if ($request->query('action') == 'edit' && $request->filled('id')) {
            $editOrder = Order::find($request->query('id'));
        }

        $query = Order::query();

        if ($status != '') {
            $query->where('status', $status);
        }

        $orders = $query->orderByDesc('id')->get();

        // Hitung jumlah tiap status untuk badge di tab filter
        $countAll     = Order::count();
        $countPending = Order::where('status', 'Pending')->count();
        $countDp      = Order::where('status', 'DP')->count();
        $countLunas   = Order::where('status', 'Lunas')->count();
        $countSelesai = Order::where('status', 'Selesai')->count();

        return view('admin.admin-orders', compact(
            'orders',
            'status',
            'editOrder',
            'countAll',
            'countPending',
            'countDp',
            'countLunas',
            'countSelesai'
        ));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status'        => 'required|in:Pending,DP,Lunas,Selesai',
            'shipping_cost' => 'nullable|numeric|min:0',
            'event_date'    => 'required|date',
            'event_time'    => 'required|string|max:50',
        ]);

        $validated['shipping_cost'] = $validated['shipping_cost'] ?? 0;

        $order->update($validated);

        return redirect()->route('admin.orders')->with('success', 'Pesanan ' . $order->order_code . ' berhasil diperbarui!');
    }
}