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
        $countDitolak = Order::where('status', 'Ditolak')->count();

        return view('admin.admin-orders', compact(
            'orders',
            'status',
            'editOrder',
            'countAll',
            'countPending',
            'countDp',
            'countLunas',
            'countSelesai',
            'countDitolak'
        ));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status'           => 'required|string|in:Pending,DP,Proses,Lunas,Selesai,Ditolak',
            'shipping_cost'    => 'nullable|integer|min:0',
            'event_date'       => 'nullable|date',
            'event_time'       => 'nullable|string|max:50',
            'rejection_reason' => 'nullable|required_if:status,Ditolak|string|max:500',
        ]);

        $order->update([
            'status'           => $validated['status'],
            'shipping_cost'    => (int) ($validated['shipping_cost'] ?? $order->shipping_cost ?? 0),
            'event_date'       => $validated['event_date'] ?? $order->event_date,
            'event_time'       => $validated['event_time'] ?? $order->event_time,
            'rejection_reason' => $validated['status'] === 'Ditolak'
                ? $validated['rejection_reason']
                : null,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}