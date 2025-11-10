<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers\OrdersRelationManager;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool { return auth()->user()?->can('manage customers') ?? false; }
    public static function canCreate(): bool { return auth()->user()?->can('manage customers') ?? false; }
    public static function canEdit($_record): bool { return auth()->user()?->can('manage customers') ?? false; }
    public static function canDelete($_record): bool { return auth()->user()?->can('manage customers') ?? false; }
    public static function canDeleteAny(): bool { return auth()->user()?->can('manage customers') ?? false; }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Customer')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')->required(),
                                Forms\Components\TextInput::make('phone')->required()->unique(ignoreRecord: true),
                                Forms\Components\TextInput::make('email')->email()->unique(ignoreRecord: true)->nullable(),
                            ]),
                        Forms\Components\KeyValue::make('shipping_address')->columnSpanFull(),
                        Forms\Components\KeyValue::make('billing_address')->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('orders_count')->label('Total Orders')->sortable(),
                Tables\Columns\TextColumn::make('orders_sum_grand_total')->money('VND', true)->label('Total Spent')->sortable(),
                Tables\Columns\TextColumn::make('updated_at')->since()->toggleable(),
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
            OrdersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('orders')
            ->withSum('orders', 'grand_total');
    }
}

