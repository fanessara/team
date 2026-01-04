<?php

namespace App\Filament\Resources\ShippingRates;

use App\Filament\Resources\ShippingRates\Pages\CreateShippingRate;
use App\Filament\Resources\ShippingRates\Pages\EditShippingRate;
use App\Filament\Resources\ShippingRates\Pages\ListShippingRates;
use App\Filament\Resources\ShippingRates\Schemas\ShippingRateForm;
use App\Filament\Resources\ShippingRates\Tables\ShippingRatesTable;
use App\Models\ShippingRate;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShippingRateResource extends Resource
{
    protected static ?string $model = ShippingRate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Biaya Pengiriman';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('location')
                    ->label('Nama Wilayah / Kecamatan')
                    ->required()
                    ->placeholder('Contoh: Medan Amplas')
                    ->maxLength(255),

                TextInput::make('price')
                    ->label('Biaya Ongkir')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            // Kolom Nama Wilayah
            TextColumn::make('location')
                ->label('Wilayah')
                ->searchable() // Bisa dicari
                ->sortable(),

            // Kolom Harga (Format Rupiah)
            TextColumn::make('price')
                ->label('Ongkos Kirim')
                ->money('IDR') // Format Rp 15.000
                ->sortable(),

            // Tanggal dibuat (Opsional)
            TextColumn::make('updated_at')
                ->label('Terakhir Diupdate')
                ->date(),
        ])
        ->filters([
            //
        ])
        ->actions([
            EditAction::make(),
            DeleteAction::make(),
        ])
        ->bulkActions([
            BulkActionGroup::make([
            DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListShippingRates::route('/'),
            'create' => CreateShippingRate::route('/create'),
            'edit' => EditShippingRate::route('/{record}/edit'),
        ];
    }
}
