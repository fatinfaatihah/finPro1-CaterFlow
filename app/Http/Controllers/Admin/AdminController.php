<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Cashflow;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // 1. Total Pesanan
        $totalOrders = Order::count();

        // 2. Pendapatan Bulan Ini (dari total_price pesanan bulan ini yang statusnya DP / Lunas / Selesai)
        $pendapatanBulanIni = Order::whereMonth('event_date', Carbon::now()->month)
            ->whereYear('event_date', Carbon::now()->year)
            ->whereIn('status', ['DP', 'Lunas', 'Selesai'])
            ->sum('total_price');

        // 3. Pesanan Pending (perlu konfirmasi)
        $pending = Order::where('status', 'Pending')->count();

        // 4. Katering Selesai / Lunas
        $selesai = Order::whereIn('status', ['Lunas', 'Selesai'])->count();

        // 5. Status Breakdown untuk Persentase
        $danaPertama = Order::where('status', 'DP')->count();

        // 6. Jadwal Pengiriman Terdekat (Kecualikan yang statusnya sudah Selesai)
        $jadwalTerdekat = Order::where('status', '!=', 'Selesai')
            ->orderBy('event_date', 'asc')
            ->limit(3)
            ->get();

        return view('admin.admin-dashboard', compact(
            'totalOrders',
            'pendapatanBulanIni',
            'pending',
            'selesai',
            'danaPertama',
            'jadwalTerdekat'
        ));
    }

    public function menu()
    {
        return view('admin.admin-menu');   
    }

    public function orders()
    {
        return view('admin.admin-orders');   
    }

    public function calender()
    {
        return view('admin.admin-calender');   
    }

    public function cashflow()
    {
        return view('admin.admin-cashflow');   
    }

    public function inquiries()
    {
        return view('admin.admin-inquiries');   
    }
}