<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingRate;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // 1. Tampilkan Halaman Keranjang (Ambil dari Database)
    public function index()
    {
        $sessionId = Session::getId();

        $shippingRates = ShippingRate::all();
        
        // Cari Order yang statusnya masih 'cart' milik session ini
        $order = Order::with('items.product')
                      ->where('session_id', $sessionId)
                      ->where('status', 'cart')
                      ->first();

        return view('frontEnd.cart', compact('order', 'shippingRates'));
    }

    // 2. Logic Tambah ke Keranjang (Ajax)
    public function addToCart(Request $request)
    {
        $product = Product::find($request->product_id);
        $sessionId = Session::getId();

        // A. Cari atau Buat "Keranjang" (Order status cart)
        $order = Order::firstOrCreate(
            [
                'session_id' => $sessionId, 
                'status' => 'cart'
            ],
            [
                'total_price' => 0,
                // Field lain biarkan null dulu
            ]
        );

        // B. Cek apakah produk sudah ada di keranjang?
        $existingItem = OrderItem::where('order_id', $order->id)
                                 ->where('product_id', $product->id)
                                 ->first();

        if ($existingItem) {
            // Kalau ada, update jumlahnya
            $existingItem->quantity += 1;
            $existingItem->subtotal = $existingItem->quantity * $product->price;
            $existingItem->save();
        } else {
            // Kalau belum, buat item baru
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => 1,
                'unit_price' => $product->price,
                'subtotal' => $product->price,
            ]);
        }

        // C. Update Total Harga di Tabel Order (Rekap)
        $grandTotal = $order->items()->sum('subtotal');
        $order->update(['total_price' => $grandTotal]);

        return response()->json([
            'status' => 'success', 
            'message' => 'Masuk keranjang!',
            'total_items' => $order->items()->count()
        ]);
    }

    // 3. Logic Hapus Item
    public function removeItem($itemId)
    {
        $item = OrderItem::find($itemId);
        if($item) {
            $order = $item->order;
            $item->delete();
            
            // Recalculate total
            $order->update(['total_price' => $order->items()->sum('subtotal')]);
        }
        return redirect()->back();
    }

    // Update Jumlah Item (Plus / Minus)
    public function updateQuantity($itemId, $action)
    {
        $item = OrderItem::find($itemId);
        
        if(!$item) {
            return redirect()->back();
        }

        // Logika Plus / Minus
        if ($action == 'plus') {
            $item->quantity += 1;
        } elseif ($action == 'minus') {
            if ($item->quantity > 1) {
                $item->quantity -= 1;
            } else {
                // Opsional: Kalau quantity 1 dikurang lagi, mau dihapus?
                // Untuk sekarang kita biarkan mentok di 1.
                return redirect()->back()->with('error', 'Minimal pesanan 1 kue');
            }
        }

        // Update Subtotal Item
        $item->subtotal = $item->quantity * $item->unit_price;
        $item->save();

        // Update Total Harga Order Utama
        $order = $item->order;
        $order->total_price = $order->items->sum('subtotal');
        $order->save();

        return redirect()->back();
    }
}
