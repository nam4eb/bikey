<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandResource\Pages;
use App\Models\Brand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\SpatieMediaLibrary\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\SpatieMediaLibrary\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 0;

    public static function canViewAny(): bool { return auth()->user()?->can('manage brands') ?? false; }
    public static function canCreate(): bool { return auth()->user()?->can('manage brands') ?? false; }
    public static function canEdit($_record): bool { return auth()->user()?->can('manage brands') ?? false; }
    public static function canDelete($_record): bool { return auth()->user()?->can('manage brands') ?? false; }
    public static function canDeleteAny(): bool { return auth()->user()?->can('manage brands') ?? false; }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Brand Details')->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->live(debounce: 500)
                            ->afterStateUpdated(fn($state, callable $set) => $set('slug', \Str::slug($state))),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    ]),
                    Forms\Components\Textarea::make('description')->rows(2),
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('position')->numeric()->default(0),
                        Forms\Components\Toggle::make('active')->default(true),
                    ]),
                ]),
                Forms\Components\Section::make('Logo')->schema([
                    SpatieMediaLibraryFileUpload::make('logo')
                        ->collection('brand-logos')
                        ->image(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('logo')->collection('brand-logos'),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('products_count')->counts('products')->sortable(),
                Tables\Columns\ToggleColumn::make('active')->sortable(),
                Tables\Columns\TextColumn::make('position')->sortable(),
                Tables\Columns\TextColumn::make('updated_at')->since()->toggleable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('active'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBrands::route('/'),
            'create' => Pages\CreateBrand::route('/create'),
            'edit' => Pages\EditBrand::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withCount('products');
    }
}

