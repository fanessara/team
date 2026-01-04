<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\ShippingRate;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('invoice_number')
                    ->disabled()
                    ->dehydrated(),
                TextInput::make('customer_name')
                    ->required()
                    ->label('Nama Pelanggan'),
                TextInput::make('customer_phone')
                    ->tel()
                    ->required()
                    ->label('No. WhatsApp'),
                TextInput::make('customer_email')
                    ->email()
                    ->nullable()
                    ->label('Email'),
                Textarea::make('customer_address')
                    ->required()
                    ->columnSpanFull()
                    ->label('Alamat Lengkap'),
                Select::make('customer_district')
                    ->label('Wilayah Pengiriman')
                    ->searchable()
                    ->required()
                    // Tampilkan Opsi: "Medan Amplas - Rp 15.000"
                    ->options(function () {
                        return ShippingRate::all()->mapWithKeys(function ($rate) {
                            return [
                                $rate->location => $rate->location . ' (Rp ' . number_format($rate->price, 0, ',', '.') . ')'
                            ];
                        });
                    })
                    // FITUR REAKTIF: Kalau kecamatan diganti, hitung ulang total
                    ->live() 
                    ->afterStateUpdated(function ($state, Set $set, Get $get, $record) {
                        if (!$state) return;

                        // 1. Cari harga ongkir berdasarkan lokasi yang dipilih
                        $shipping = ShippingRate::where('location', $state)->first();
                        $ongkir = $shipping ? $shipping->price : 0;

                        // 2. Hitung Subtotal Barang
                        // Kita ambil dari database kalau sedang Edit Order
                        $subtotalBarang = 0;
                        if ($record) {
                            $subtotalBarang = $record->items()->sum('subtotal');
                        } 
                        
                        // 3. Update Kolom Total Price Otomatis
                        // Total = Subtotal Barang + Ongkir Baru
                        $set('total_price', $subtotalBarang + $ongkir);
                    }),

                // 2. BAGIAN TOTAL HARGA
                TextInput::make('total_price')
                    ->label('Total Bayar (Termasuk Ongkir)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->readOnly() // Sebaiknya ReadOnly biar admin gak salah hitung manual
                    ->dehydrated(),
                    
                Select::make('payment_method')
                    ->options([
                        'transfer' => 'Transfer Bank / QRIS',
                        'cod' => 'Bayar Ditempat (COD)',
                    ])
                    ->required()
                    ->default('transfer')
                    ->label('Metode Pembayaran'),

                Select::make('status')
                    ->options([
                        'new' => 'Baru Masuk',
                        'processing' => 'Sedang Diproses',
                        'shipping' => 'Dikirim',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->required()
                    ->default('new')
                    ->label('Status Pesanan'),
            ]);
    }
}
