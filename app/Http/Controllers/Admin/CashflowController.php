<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cashflow;
use Illuminate\Http\Request;

class CashflowController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'bulan-ini');
        $query = Cashflow::query();

       if ($filter === 'bulan-ini') {
           $query->whereMonth('transaction_date', now()->month)
           ->whereYear('transaction_date', now()->year);
        } elseif ($filter === 'bulan-lalu') {
           $query->whereMonth('transaction_date', now()->subMonth()->month)
          ->whereYear('transaction_date', now()->subMonth()->year);
        } elseif ($filter === 'tahun-ini') {
           $query->whereYear('transaction_date', now()->year);
    }

        $transactions = $query->orderByDesc('transaction_date')
                              ->orderByDesc('id')
                              ->get();

        $totalPemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');
        $saldoBersih = $totalPemasukan - $totalPengeluaran;

        $jumlahPemasukan = $transactions->where('type', 'pemasukan')->count();
        $jumlahPengeluaran = $transactions->where('type', 'pengeluaran')->count();

        return view('admin.admin-cashflow', compact(
            'transactions',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoBersih',
            'jumlahPemasukan',
            'jumlahPengeluaran',
            'filter'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'             => 'required|in:pemasukan,pengeluaran',
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string|max:1000',
            'amount'           => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
        ]);

        Cashflow::create($validated);

        return redirect()->route('admin.cashflow')->with('success', 'Transaksi kas berhasil ditambahkan!');
    }

    public function destroy(Cashflow $cashflow)
    {
    $cashflow->delete();
    return redirect()->route('admin.cashflow')->with('success', 'Transaksi kas berhasil dihapus!');
    }   
}