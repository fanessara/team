<?php

namespace Database\Seeders;

use App\Models\ShippingRate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShippingRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rates = [
            // ZONA 1: MEDAN KOTA & DEKAT (Rp 15.000)
            ['location' => 'Medan Amplas', 'price' => 15000],
            ['location' => 'Medan Kota', 'price' => 15000],
            ['location' => 'Medan Area', 'price' => 15000],
            ['location' => 'Medan Denai', 'price' => 15000],
            ['location' => 'Medan Johor', 'price' => 15000],
            ['location' => 'Medan Maimun', 'price' => 15000],
            ['location' => 'Medan Polonia', 'price' => 15000],

            // ZONA 2: MEDAN TENGAH (Rp 20.000)
            ['location' => 'Medan Baru', 'price' => 20000],
            ['location' => 'Medan Petisah', 'price' => 20000],
            ['location' => 'Medan Barat', 'price' => 20000],
            ['location' => 'Medan Timur', 'price' => 20000],
            ['location' => 'Medan Perjuangan', 'price' => 20000],
            ['location' => 'Medan Tembung', 'price' => 20000],

            // ZONA 3: MEDAN PINGGIRAN (Rp 25.000)
            ['location' => 'Medan Helvetia', 'price' => 25000],
            ['location' => 'Medan Sunggal', 'price' => 25000],
            ['location' => 'Medan Selayang', 'price' => 25000],
            ['location' => 'Medan Tuntungan', 'price' => 25000],
            ['location' => 'Medan Deli', 'price' => 25000],
            ['location' => 'Medan Marelan', 'price' => 25000],
            ['location' => 'Medan Labuhan', 'price' => 25000],
            ['location' => 'Medan Belawan', 'price' => 25000],

            // ZONA 4: LUAR KOTA DEKAT (Rp 30.000 - 50.000)
            ['location' => 'Kota Binjai', 'price' => 30000],
            ['location' => 'Deli Serdang (Umum)', 'price' => 40000],
            ['location' => 'Tanjung Morawa', 'price' => 35000],
            ['location' => 'Lubuk Pakam', 'price' => 50000],
            
            // Opsi Default buat orang jauh
            ['location' => 'Luar Kota Lainnya', 'price' => 50000],
        ];

        // Masukkan ke Database
        foreach ($rates as $rate) {
            ShippingRate::create($rate);
        }
    }
}
