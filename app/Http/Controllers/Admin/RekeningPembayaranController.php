<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RekeningPembayaran;
use Illuminate\Http\Request;

class RekeningPembayaranController extends Controller
{
    public function tampil()
    {
        $daftarRekening = RekeningPembayaran::latest()->get();
        return view('admin.admin-rekening', compact('daftarRekening'));
    }

    public function simpan(Request $request)
    {
        $dataValid = $request->validate([
            'nama_bank'      => 'required|string|max:50',
            'nomor_rekening' => 'required|string|max:50',
            'atas_nama'      => 'required|string|max:100',
        ]);

        RekeningPembayaran::create($dataValid);

        return redirect()->back()->with('success', 'Rekening berhasil ditambahkan!');
    }

    public function ubah(Request $request, RekeningPembayaran $rekening)
    {
        $dataValid = $request->validate([
            'nama_bank'      => 'required|string|max:50',
            'nomor_rekening' => 'required|string|max:50',
            'atas_nama'      => 'required|string|max:100',
        ]);

        $rekening->update($dataValid);

        return redirect()->back()->with('success', 'Rekening berhasil diubah!');
    }

    public function hapus(RekeningPembayaran $rekening)
    {
        $rekening->delete();

        return redirect()->back()->with('success', 'Rekening berhasil dihapus!');
    }
}