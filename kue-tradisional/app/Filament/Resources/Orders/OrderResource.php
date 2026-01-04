<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'order';

    public static function form(Schema $schema): Schema
    {
        return OrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            // 1. Invoice Number (Bisa di-search & copy)
            TextColumn::make('invoice_number')
                ->label('No. Invoice')
                ->searchable()
                ->sortable()
                ->copyable(), // Fitur keren: bisa dicopy klik satu kali

            // 2. Nama Customer
            TextColumn::make('customer_name')
                ->label('Pelanggan')
                ->searchable()
                ->sortable()
                ->weight('bold'), // Tebalkan biar jelas

            // 3. DAFTAR BARANG YANGDIPESAN (Ini yang kamu minta!) 🔥
            TextColumn::make('items.product_name') // Mengambil relasi items -> kolom product_name
                ->label('Pesanan')
                ->listWithLineBreaks() // Biar turun ke bawah (list)
                ->limitList(3) // Kalau items lebih dari 3, muncul "... and 2 more"
                ->bulleted() // Kasih bullet point biar rapi
                ->searchable(), // Jadi bisa cari "Siapa yang pesan Risol?"

            // 4. Total Harga
            TextColumn::make('total_price')
                ->money('IDR')
                ->label('Total')
                ->sortable(),

            // 5. Status
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'new' => 'info',
                    'processing' => 'warning',
                    'shipping' => 'primary',
                    'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'gray',
                }),
        ])
        ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            
            ItemsRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        // Ambil query bawaan, TAPI buang yang statusnya 'cart'
        return parent::getEloquentQuery()->withoutGlobalScopes()->where('status', '!=', 'cart');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
