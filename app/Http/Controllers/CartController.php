<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        } else {
            $cart = array_filter($cart, fn($item) => is_array($item) && isset($item['price'], $item['quantity']));
        }
        session()->put('cart', $cart);

        return view('user.user-checkout', compact('cart'));
    }

    public function add(Request $request, int $id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json(['success' => false, 'message' => 'Menu tidak ditemukan'], 404);
        }

        if ($menu->status !== 'Tersedia') {
            return response()->json(['success' => false, 'message' => 'Maaf, menu ini sedang habis'], 400);
        }

        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        } else {
            $cart = array_filter($cart, fn($item) => is_array($item));
        }

        $minPortion = max(1, (int) ($menu->min_portion ?? 1));

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = (int) $cart[$id]['quantity'] + 1;
        } else {
            $cart[$id] = [
                'name'        => $menu->name,
                'price'       => $menu->price,
                'image'       => $menu->image ?? 'assets/img/nasibox.jpg',
                'quantity'    => $minPortion,
                'min_portion' => $minPortion,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success'     => true,
            'message'     => $menu->name . ' berhasil masuk keranjang!',
            'total_items' => count($cart),
        ]);
    }

    public function remove(Request $request)
    {
        $id = $request->id;
        $cart = session()->get('cart', []);

        if ($id && isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return response()->json([
            'success'     => true,
            'total_items' => count($cart),
        ]);
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.dashboard')->with('error', 'Keranjang masih kosong.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone'         => 'required|string|max:30',
            'address'       => 'required|string|max:500',
            'event_date'    => 'required|date|after_or_equal:today',
            'event_time'    => 'required|string|max:50',
            'notes'         => 'nullable|string|max:500',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'quantities'    => 'nullable|array',
        ]);

        $itemsList = [];
        $totalPrice = 0;

        foreach ($cart as $id => $item) {
            $minPortion = max(1, (int) ($item['min_portion'] ?? 1));
            $qty = isset($validated['quantities'][$id]) ? (int) $validated['quantities'][$id] : (int) $item['quantity'];

            if ($qty < $minPortion) {
                $qty = $minPortion;
            }

            $totalPrice += $item['price'] * $qty;
            $itemsList[] = $item['name'] . ' - ' . $qty . ' porsi';
        }

        $proofPath = 'storage/' . $request->file('payment_proof')->store('payment-proofs', 'public');
        $nextNumber = (int) (Order::max('id') ?? 0) + 1001;

        Order::create([
            'user_id'       => Auth::id(),
            'order_code'    => 'CF-' . $nextNumber,
            'customer_name' => $validated['customer_name'],
            'order_items'   => implode(', ', $itemsList),
            'address'       => $validated['address'] . ' (HP: ' . $validated['phone'] . ')',
            'event_date'    => $validated['event_date'],
            'event_time'    => $validated['event_time'] . ' WIB',
            'total_price'   => $totalPrice,
            'shipping_cost' => 0,
            'status'        => 'Pending',
            'payment_proof' => $proofPath,
        ]);

        session()->forget('cart');

        return redirect()->route('user.orders')->with('success', 'Pesanan berhasil dikirim! Menunggu verifikasi admin.');
    }
}