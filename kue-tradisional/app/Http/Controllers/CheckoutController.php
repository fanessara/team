<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $sessionId = \Illuminate\Support\Facades\Session::getId();
        $order = Order::where('session_id', $sessionId)->where('status', 'cart')->first();

    if(!$order || $order->items->count() == 0) {
        return redirect()->route('shop')->with('error', 'Keranjang kosong bro!');
    }

    return view('frontEnd.checkout', compact('order'));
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
        
        // Kita cari ordernya. Karena pakai Server-Side Cart, items & quantity-nya SUDAH TERSIMPAN di sini.
        $order = Order::where('session_id', $sessionId)
                                ->where('status', 'cart')
                                ->first();

        // Cek kalau keranjang kosong/expired
        if(!$order || $order->items->count() == 0) {
            return redirect()->route('shop')->with('error', 'Keranjang belanja kosong/kadaluarsa.');
        }

        // 3. Hitung Ongkir (Server Side Calculation)
        $shippingCost = 0;
        if ($request->city == 'medan') $shippingCost = 15000;
        elseif ($request->city == 'binjai') $shippingCost = 25000;
        else $shippingCost = 50000;

        // Total Baru = Total Harga Barang (yg sudah ada di DB) + Ongkir
        $grandTotal = $order->total_price + $shippingCost;
        
        // Generate Invoice Unik
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

        $order->update([
            'invoice_number' => $invoiceNumber,
            'customer_name' => $request->first_name . ' ' . $request->last_name,
            'customer_phone' => $request->phone,
            'customer_email' => $request->email ?? '-',
            'customer_address' => $request->address,
            'customer_district' => $request->city,
            'total_price' => $grandTotal, 
            'status' => 'new',
        ]);

        $nomorAdmin = '6289635678186'; 
        $pesan = "Halo Admin, Order Baru! No Invoice: $invoiceNumber. Total: Rp " . number_format($grandTotal, 0, ',', '.');
        
        return redirect("https://wa.me/$nomorAdmin?text=$pesan");
    }
}
