<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\SpatieMediaLibrary\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\SpatieMediaLibrary\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool { return auth()->user()?->can('manage categories') ?? false; }
    public static function canCreate(): bool { return auth()->user()?->can('manage categories') ?? false; }
    public static function canEdit($_record): bool { return auth()->user()?->can('manage categories') ?? false; }
    public static function canDelete($_record): bool { return auth()->user()?->can('manage categories') ?? false; }
    public static function canDeleteAny(): bool { return auth()->user()?->can('manage categories') ?? false; }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Category Details')->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->live(debounce: 500)
                        ->afterStateUpdated(fn($state, callable $set) => $set('slug', \Str::slug($state))),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                ]),
                Forms\Components\Select::make('parent_id')
                    ->relationship('parent', 'name')
                    ->searchable()
                    ->label('Parent Category')
                    ->nullable(),
                Forms\Components\Textarea::make('description')->rows(2),
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('position')->numeric()->default(0),
                    Forms\Components\Toggle::make('active')->default(true),
                ]),
            ]),
            Forms\Components\Section::make('Image')->schema([
                SpatieMediaLibraryFileUpload::make('image')
                    ->collection('category-images')
                    ->image(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->collection('category-images'),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('parent.name')->label('Parent')->toggleable(),
                Tables\Columns\TextColumn::make('products_count')->counts('products')->sortable(),
                Tables\Columns\IconColumn::make('active')->boolean()->sortable(),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withCount('products')->with('parent');
    }
}

