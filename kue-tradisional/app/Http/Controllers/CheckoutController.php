<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingRate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $sessionId = Session::getId();
        $order = Order::where('session_id', $sessionId)->where('status', 'cart')->first();

    if(!$order || $order->items->count() == 0) {
        return redirect()->route('shop')->with('error', 'Keranjang kosong bro!');
    }

    $shippingRates = ShippingRate::all();

    return view('frontEnd.checkout', compact('order', 'shippingRates'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'city' => 'required',
        ]);

        // 2. Ambil Order yang statusnya masih 'cart' milik user ini
        $sessionId = Session::getId();

        $rate = ShippingRate::where('location', $request->city)->first();

        $shippingCost = $rate ? $rate->price : 50000;
        
        // Kita cari ordernya. Karena pakai Server-Side Cart, items & quantity-nya SUDAH TERSIMPAN di sini.
        $order = Order::where('session_id', $sessionId)
                                ->where('status', 'cart')
                                ->first();

        // Cek kalau keranjang kosong/expired
        if(!$order || $order->items->count() == 0) {
            return redirect()->route('shop')->with('error', 'Keranjang belanja kosong/kadaluarsa.');
        }

        // Total Baru = Total Harga Barang (yg sudah ada di DB) + Ongkir
        $grandTotal = $order->total_price + $shippingCost;
        
        // Generate Invoice Unik
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

        $fullName = $request->first_name . ' ' . $request->last_name;

        $order->update([
            'invoice_number' => $invoiceNumber,
            'customer_name' => $request->first_name . ' ' . $request->last_name,
            'customer_phone' => $request->phone,
            'customer_email' => $request->email ?: null,
            'customer_address' => $request->address,
            'customer_district' => $request->city,
            'payment_method' => $request->payment_method ?? 'transfer',
            'total_price' => $grandTotal, 
            'status' => 'new',
        ]);

        $itemsList = "";
        foreach ($order->items as $index => $item) {
            // Format: 1. Nama Kue (x2) - Rp 30.000
            $no = $index + 1;
            $itemsList .= "{$no}. {$item->product_name} (x{$item->quantity}) - Rp " . number_format($item->subtotal, 0, ',', '.') . "\n";
        }

        // b. Format Mata Uang
        $ongkirFormatted = "Rp " . number_format($shippingCost, 0, ',', '.');
        $totalFormatted = "Rp " . number_format($grandTotal, 0, ',', '.');
        
        $message = "Halo Pondok Kue, saya mau pesan nih dengan pesanan:\n\n";
        $message .= "*Invoice:* {$invoiceNumber}\n";
        $message .= "*Nama Lengkap:* {$fullName}\n";
        $message .= "*Metode Pembayaran:* " . strtoupper($request->payment_method) . "\n";
        $message .= "*Alamat:* {$request->address}\n\n";
        
        $message .= "*Order Items:*\n";
        $message .= $itemsList . "\n";
        
        $message .= "*Wilayah Pengiriman:* {$request->city} ({$ongkirFormatted})\n";
        $message .= "----------------------------------\n";
        $message .= "*TOTAL BAYAR: {$totalFormatted}*";

        // 7. Redirect ke WhatsApp
        $nomorAdmin = '6289635678186'; 
        
        // Fungsi urlencode() penting agar spasi dan enter terbaca oleh link WA
        return redirect("https://wa.me/{$nomorAdmin}?text=" . urlencode($message));
    }
}
