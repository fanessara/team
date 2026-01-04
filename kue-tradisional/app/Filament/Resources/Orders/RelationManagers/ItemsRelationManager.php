<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $relatedResource = OrderResource::class;

    public function table(Table $table): Table
    {
        return $table
        ->recordTitleAttribute('product_name')
        ->columns([
            // Tampilkan Gambar Produk (Ambil dari relasi product)
            ImageColumn::make('product.image')
                ->label('Foto')
                ->square(),

            TextColumn::make('product_name')
                ->label('Nama Produk')
                ->weight('bold'),

            TextColumn::make('quantity')
                ->label('Qty'),

            TextColumn::make('unit_price')
                ->money('IDR')
                ->label('Harga Satuan'),

            TextColumn::make('subtotal')
                ->money('IDR')
                ->label('Subtotal')
                ->summarize(Sum::make()->money('IDR')), // Fitur Keren: Auto Total di bawah tabel
        ]);
    }
}
