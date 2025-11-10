<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use App\Models\Variant;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $recordTitleAttribute = 'product_name';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(4)
                    ->schema([
                        Forms\Components\Select::make('variant_id')
                            ->options(function () {
                                return Variant::query()
                                    ->with('product')
                                    ->get()
                                    ->mapWithKeys(fn ($v) => [
                                        $v->id => $v->sku . ' - ' . ($v->product->name ?? '')
                                    ])->toArray();
                            })
                            ->searchable()
                            ->preload()
                            ->label('Variant')
                            ->required(),
                        Forms\Components\TextInput::make('product_name')
                            ->required(),
                        Forms\Components\TextInput::make('sku')
                            ->required(),
                        Forms\Components\TextInput::make('quantity')->numeric()->default(1)->required(),
                        Forms\Components\TextInput::make('unit_price')->numeric()->required(),
                        Forms\Components\TextInput::make('discount_total')->numeric()->default(0),
                        Forms\Components\TextInput::make('tax_total')->numeric()->default(0),
                        Forms\Components\TextInput::make('line_total')->numeric()->default(0),
                        Forms\Components\KeyValue::make('meta')->columnSpanFull(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product_name')->searchable(),
                Tables\Columns\TextColumn::make('sku')->searchable(),
                Tables\Columns\TextColumn::make('quantity')->sortable(),
                Tables\Columns\TextColumn::make('unit_price')->money('VND', true)->sortable(),
                Tables\Columns\TextColumn::make('discount_total')->money('VND', true)->sortable(),
                Tables\Columns\TextColumn::make('tax_total')->money('VND', true)->sortable(),
                Tables\Columns\TextColumn::make('line_total')->money('VND', true)->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}

