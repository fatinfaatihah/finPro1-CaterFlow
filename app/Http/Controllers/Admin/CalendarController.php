<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $now          = Carbon::now();
        $currentYear  = (int) $request->query('year', $now->year);
        $currentMonth = (int) $request->query('month', $now->month);

        $orders = Order::all()->map(function ($order) {
            return [
                'id'      => $order->id,
                'name'    => $order->customer_name ?? 'Pesanan Katering',
                'date'    => $order->event_date ? Carbon::parse($order->event_date)->format('Y-m-d') : null,
                'time'    => $order->event_time ?? '10:00',
                'menu'    => $order->menu_name ?? 'Paket Katering',
                'status'  => $order->status ?? 'Pending',
                'portion' => $order->total_portion ?? 0,
            ];
        });

        return view('admin.admin-calender', compact('orders', 'currentYear', 'currentMonth'));
    }
}