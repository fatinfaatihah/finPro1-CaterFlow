<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InquiryController extends Controller
{
    // User mengirim pertanyaan dari halaman Riwayat Pesanan
    public function store(Request $request, Order $order)
    {
        // Pastikan pesanan milik user yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'question' => 'required|string|max:1000',
        ]);

        Inquiry::create([
            'order_id' => $order->id,
            'user_id'  => Auth::id(),
            'question' => $validated['question'],
        ]);

        return redirect()->route('user.orders')->with('success', 'Pertanyaan Anda terkirim ke admin! Silakan tunggu balasannya.');
    }

    // Admin melihat daftar pertanyaan masuk
    public function index()
    {
        $inquiries = Inquiry::with(['user', 'order'])
            ->orderByRaw('reply IS NOT NULL') // yang belum dibalas ("Baru") tampil paling atas
            ->orderByDesc('id')
            ->get();

        return view('admin.admin-inquiries', compact('inquiries'));
    }

    // Admin membalas pertanyaan user
    public function reply(Request $request, Inquiry $inquiry)
    {
        $validated = $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $inquiry->update([
            'reply'      => $validated['reply'],
            'replied_at' => now(),
        ]);

        return redirect()->route('admin.inquiries')->with('success', 'Balasan berhasil dikirim ke pelanggan.');
    }
}