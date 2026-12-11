<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        // user sudah login dan status nya 'selesai'
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        Review::updateOrCreate(
            ['order_id' => $order->id], // 1 pesanan 1 ulasan
            [
                'user_id' => Auth::id(),
                'rating'  => $validated['rating'],
                'comment' => $validated['comment'],
            ]
        );

        return redirect()->route('user.orders')->with('success', 'Terima kasih! Rating & ulasan Anda berhasil dikirim dan tampil di halaman utama.');
    }
}