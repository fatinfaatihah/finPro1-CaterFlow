<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $userMessage = $request->input('message');

        // 1. Ambil daftar menu dari database CaterFlow
        $menus = Menu::all();
        $menuList = $menus->map(function ($menu) {
            return "- {$menu->name} (Rp" . number_format($menu->price, 0, ',', '.') . "/porsi, min. {$menu->min_portion} porsi)";
        })->implode("\n");

        if (empty($menuList)) {
            $menuList = "- Menu sedang diperbarui oleh admin.";
        }

        // 2. System Prompt Detail untuk CaterFlow
        $systemPrompt = "Kamu adalah Asisten AI resmi untuk CaterFlow, platform layanan pemesanan katering modern.\n"
            . "Tugasmu menjawab pertanyaan pengunjung atau pelanggan dengan ramah, hangat, jelas, dan ringkas dalam Bahasa Indonesia.\n\n"
            . "Informasi Layanan & Menu CaterFlow saat ini:\n"
            . $menuList . "\n\n"
            . "Alur Pemesanan di CaterFlow:\n"
            . "1. Pilih Menu: Tentukan varian menu atau paket acara yang diinginkan.\n"
            . "2. Hitung Budget & Porsi: Tentukan jumlah porsi sesuai kebutuhan acara.\n"
            . "3. Pemesanan & Pembayaran: Buat pesanan melalui dashboard user, lalu lakukan pembayaran DP atau lunas dan upload bukti bayar.\n"
            . "4. Pengiriman: Makanan hangat disiapkan dan dikirim tepat waktu sesuai tanggal dan jam acara.\n\n"
            . "Informasi Status Pesanan:\n"
            . "- Pending: Pesanan baru masuk, menunggu konfirmasi admin.\n"
            . "- DP: Pembayaran uang muka sudah dikonfirmasi.\n"
            . "- Lunas: Pembayaran penuh selesai dan pesanan siap diproses.\n"
            . "- Selesai: Pesanan sudah dikirim dan acara selesai.\n"
            . "- Ditolak: Pesanan tidak dapat diproses dan alasan penolakannya dapat dilihat pelanggan pada halaman Riwayat Pesanan.";

        try {
            $apiKey = env('GEMINI_API_KEY');

            if (empty($apiKey)) {
                return response()->json([
                    'reply' => 'Error: GEMINI_API_KEY belum diisi di file .env.'
                ], 500);
            }

            $response = Http::withoutVerifying()
            ->timeout(25)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key={$apiKey}", [
                  'system_instruction' => [
            'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => [
               [
                'role'  => 'user',
                'parts' => [['text' => $userMessage]],
             ],
            ],
        ]);

            if ($response->successful()) {
                $replyText = data_get($response->json(), 'candidates.0.content.parts.0.text');

                return response()->json([
                    'reply' => $replyText ?: 'Maaf, saya belum bisa memproses pesan tersebut.'
                ]);
            }

            $apiError = data_get($response->json(), 'error.message') ?? ('HTTP ' . $response->status());
            return response()->json([
                'reply' => 'Gagal dari Gemini AI (' . $apiError . ')'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Error server: ' . $e->getMessage()
            ], 500);
        }
    }
}
