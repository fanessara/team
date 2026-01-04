<?php

use App\Models\Order;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    
    // 1. Cari keranjang sampah (Status 'cart' & Sudah > 7 hari)
    $sampah = Order::where('status', 'cart')
                   ->where('updated_at', '<', now()->subDays(7));
    
    // 2. Hitung berapa yang mau dihapus (buat log aja)
    $jumlah = $sampah->count();
    
    // 3. Eksekusi Hapus!
    // Berkat cascadeOnDelete, order_items-nya juga otomatis hilang.
    $sampah->delete();
    
    // (Opsional) Tulis ke log biar tau
    if ($jumlah > 0) {
        \Log::info("Berhasil membersihkan $jumlah keranjang sampah otomatis.");
    }

})->daily();
