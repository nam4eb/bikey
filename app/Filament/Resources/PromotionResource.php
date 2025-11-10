<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PromotionResource\Pages;
use App\Models\Promotion;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PromotionResource extends Resource
{
    protected static ?string $model = Promotion::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';
    protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool { return auth()->user()?->can('manage promotions') ?? false; }
    public static function canCreate(): bool { return auth()->user()?->can('manage promotions') ?? false; }
    public static function canEdit($record): bool { return auth()->user()?->can('manage promotions') ?? false; }
    public static function canDelete($record): bool { return auth()->user()?->can('manage promotions') ?? false; }
    public static function canDeleteAny(): bool { return auth()->user()?->can('manage promotions') ?? false; }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Promotion')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')->required(),
                                Forms\Components\TextInput::make('code')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->rule('alpha_dash')
                                    ->transformStateUsing(fn ($state) => strtoupper($state)),
                            ]),
                        Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('type')->options([
                                    'percent' => 'Percent',
                                    'fixed' => 'Fixed',
                                ])->required()->default('percent'),
                                Forms\Components\TextInput::make('value')->numeric()->required()->default(0),
                                Forms\Components\Toggle::make('active')->default(true),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Forms\Components\DateTimePicker::make('starts_at')->seconds(false),
                                Forms\Components\DateTimePicker::make('ends_at')->seconds(false),
                            ]),
                        Forms\Components\Textarea::make('description')->rows(2),
                        Forms\Components\KeyValue::make('meta')->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('code')->badge()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('type')->sortable(),
                Tables\Columns\TextColumn::make('value')->sortable(),
                Tables\Columns\IconColumn::make('active')->boolean()->sortable(),
                Tables\Columns\TextColumn::make('starts_at')->since()->toggleable(),
                Tables\Columns\TextColumn::make('ends_at')->since()->toggleable(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPromotions::route('/'),
            'create' => Pages\CreatePromotion::route('/create'),
            'edit' => Pages\EditPromotion::route('/{record}/edit'),
        ];
    }
}

