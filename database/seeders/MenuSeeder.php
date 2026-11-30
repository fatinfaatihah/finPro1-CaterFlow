<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // tampilan awal nya aja
            [
                'name'        => 'Nasi Box',
                'category'    => 'nasi-box',
                'price'       => 25000,
                'min_portion' => 20,
                'status'      => 'Tersedia',
                'image'       => 'assets/img/nasibox.jpg',
            ],
            [
                'name'        => 'Aneka Makanan Prasmanan',
                'category'    => 'prasmanan',
                'price'       => 70000,
                'min_portion' => 50,
                'status'      => 'Tersedia',
                'image'       => 'assets/img/prasmanan1.jpg',
            ],
            [
                'name'        => 'Aneka Jajanan Pasar',
                'category'    => 'snack-box',
                'price'       => 10000,
                'min_portion' => 25,
                'status'      => 'Tersedia',
                'image'       => 'assets/img/jajananpasar.jpg',
            ],
            [
                'name'        => 'Dessert',
                'category'    => 'dessert',
                'price'       => 20000,
                'min_portion' => 15,
                'status'      => 'Tersedia',
                'image'       => 'assets/img/dessertpudding.jpg',
            ],

            // 3 Paket Anggaran di Landing Page + 1 Pelengkap (Total 8 Menu)
            [
                'name'        => 'Paket Hemat (Acara Kecil)',
                'category'    => 'nasi-box',
                'price'       => 22000,
                'min_portion' => 20,
                'status'      => 'Tersedia',
                'image'       => 'assets/img/nasibox.jpg',
            ],
            [
                'name'        => 'Paket Favorit (Syukuran & Kantor)',
                'category'    => 'nasi-box',
                'price'       => 35000,
                'min_portion' => 30,
                'status'      => 'Tersedia',
                'image'       => 'assets/img/nasibox.jpg',
            ],
            [
                'name'        => 'Paket Premium (Pernikahan & Event Besar)',
                'category'    => 'prasmanan',
                'price'       => 58000,
                'min_portion' => 100,
                'status'      => 'Tersedia',
                'image'       => 'assets/img/prasmanan1.jpg',
            ],
            [
                'name'        => 'Tumpeng Kuning Nusantara',
                'category'    => 'tumpeng',
                'price'       => 650000,
                'min_portion' => 20,
                'status'      => 'Tersedia',
                'image'       => 'assets/img/beranda.jpg',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}