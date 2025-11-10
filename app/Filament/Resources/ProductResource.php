<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\SpatieMediaLibrary\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\SpatieMediaLibrary\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Filament\Tables\Filters\SelectFilter;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool { return auth()->user()?->can('manage products') ?? false; }
    public static function canCreate(): bool { return auth()->user()?->can('manage products') ?? false; }
    public static function canEdit($_record): bool { return auth()->user()?->can('manage products') ?? false; }
    public static function canDelete($_record): bool { return auth()->user()?->can('manage products') ?? false; }
    public static function canDeleteAny(): bool { return auth()->user()?->can('manage products') ?? false; }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Product Tabs')->tabs([
                Forms\Components\Tabs\Tab::make('General')->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->live(debounce: 500)
                            ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->rule('alpha_dash'),
                    ]),
                    Forms\Components\Textarea::make('short_desc')->rows(2)->columnSpanFull(),
                    Forms\Components\RichEditor::make('long_desc')->columnSpanFull(),
                ]),
                Forms\Components\Tabs\Tab::make('Images')->schema([
                    SpatieMediaLibraryFileUpload::make('images')
                        ->collection('product-images')
                        ->multiple()
                        ->reorderable()
                        ->image()
                        ->columnSpanFull(),
                ]),
                Forms\Components\Tabs\Tab::make('Pricing & Status')->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('price')->numeric()->required()->default(0),
                        Forms\Components\TextInput::make('compare_price')->numeric()->nullable(),
                        Forms\Components\TextInput::make('cost_price')->numeric()->nullable(),
                    ]),
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('vat')->numeric()->default(0),
                        Forms\Components\TextInput::make('low_stock_threshold')->numeric()->default(0),
                        Forms\Components\Toggle::make('featured')->inline(false),
                    ]),
                    Forms\Components\Select::make('status')
                        ->options([
                            'available' => 'Available',
                            'out_of_stock' => 'Out of stock',
                            'coming_soon' => 'Coming soon',
                        ])
                        ->required()
                        ->default('available'),
                ]),
                Forms\Components\Tabs\Tab::make('Associations')->schema([
                    Forms\Components\Select::make('brand_id')
                        ->relationship('brand', 'name')
                        ->searchable()
                        ->required(),
                    Forms\Components\Select::make('category_id')
                        ->relationship('category', 'name')
                        ->searchable()
                        ->required(),
                ]),
                Forms\Components\Tabs\Tab::make('Specifications')->schema([
                    Forms\Components\KeyValue::make('specs')
                        ->reorderable()
                        ->keyLabel('Spec')
                        ->valueLabel('Value')
                        ->columnSpanFull(),
                ]),
                Forms\Components\Tabs\Tab::make('SEO')->schema([
                    Forms\Components\TextInput::make('meta_title'),
                    Forms\Components\Textarea::make('meta_description')->rows(2),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('primary_image')
                    ->label('Image')
                    ->collection('product-images'),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('brand.name')->label('Brand')->sortable()->toggleable(),
                Tables\Columns\TextColumn::make('category.name')->label('Category')->sortable()->toggleable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'available',
                        'danger' => 'out_of_stock',
                        'warning' => 'coming_soon',
                    ])->sortable(),
                Tables\Columns\IconColumn::make('featured')->boolean(),
                Tables\Columns\TextColumn::make('price')->money('VND', true)->sortable(),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->since()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('brand_id')->relationship('brand', 'name')->label('Brand'),
                SelectFilter::make('category_id')->relationship('category', 'name')->label('Category'),
                Tables\Filters\TernaryFilter::make('featured'),
                SelectFilter::make('status')->options([
                    'available' => 'Available',
                    'out_of_stock' => 'Out of stock',
                    'coming_soon' => 'Coming soon',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // No longer needed as we use SpatieFileUpload in the main form
            // VariantsRelationManager::class,
            // ImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['brand', 'category']);
    }
}