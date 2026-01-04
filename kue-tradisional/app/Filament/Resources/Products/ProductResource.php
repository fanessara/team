<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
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
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'product';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Produk')
                    ->components([
                        // 1. Kategori
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required()
                            ->label('Kategori'),

                        // 2. Nama Kue
                        TextInput::make('name')
                            ->required()
                            ->label('Nama Kue')
                            ->afterStateUpdatedJs(<<<'JS'
                                let name = ($state ?? '').toLowerCase();
                                let slug = name.replace(/\s+/g, '-').replace(/[^\w\-]+/g, '');
                                $set('slug', slug);
                            JS),

                        // 3. Slug
                        TextInput::make('slug')
                            ->disabled()
                            ->dehydrated()
                            ->required(),

                        // 4. Harga
                        TextInput::make('price')
                            ->required()
                            ->label('Harga')
                            ->prefix('Rp')
                            ->numeric(),

                        // 5. Status
                        Toggle::make('is_active')
                            ->label('Ready Stock?')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger'),
                        
                        Toggle::make('is_best_seller')
                            ->label('Produk Terlaris?')
                            ->onColor('warning'),
                        
                        Toggle::make('is_featured')
                            ->label('Produk Unggulan/Favorit?')
                            ->onColor('info'),

                        // 6. Gambar
                        FileUpload::make('image')
                            ->label('Foto Produk')
                            ->image()
                            ->directory('products')
                            ->disk('public')
                            ->visibility('public')
                            ->columnSpanFull()
                            ->required(),

                        // 7. Deskripsi
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->circular()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Nama Kue')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Ready')
                    ->boolean(),
                    
                IconColumn::make('is_best_seller')
                    ->label('Best Seller')
                    ->boolean()
                    ->trueColor('warning')
                    ->falseColor('gray'),

                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->trueColor('info')
                    ->falseColor('gray'),
            ])
            ->filters([])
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
