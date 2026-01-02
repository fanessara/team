<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'product';

    public static function form(Schema $schema): Schema
    {
        return $form
            ->schema([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required()
                    ->label('Kategori Kue'),

                // Nama Kue (Otomatis generate slug)
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                TextInput::make('slug')
                    ->required()
                    ->readOnly(),

                // Harga
                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                // Status Tersedia (ON/OFF)
                Toggle::make('is_available')
                    ->label('Stok Tersedia?')
                    ->default(true)
                    ->onColor('success')
                    ->offColor('danger'),

                // Deskripsi
                Textarea::make('description')
                    ->columnSpanFull(),

                // Upload Gambar
                FileUpload::make('image')
                    ->directory('products') // Masuk folder storage/app/public/products
                    ->image()
                    ->imageEditor()
                    ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Foto'),
                
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Kue'),
                    
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),
                    
                TextColumn::make('price')
                    ->money('IDR')
                    ->label('Harga'),
                
                // Icon Centang/Silang
                IconColumn::make('is_available')
                    ->boolean()
                    ->label('Ready?'),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
