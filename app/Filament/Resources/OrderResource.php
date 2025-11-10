<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool { return auth()->user()?->can('manage orders') ?? false; }
    public static function canCreate(): bool { return auth()->user()?->can('manage orders') ?? false; }
    public static function canEdit($_record): bool { return auth()->user()?->can('manage orders') ?? false; }
    public static function canDelete($_record): bool { return auth()->user()?->can('manage orders') ?? false; }
    public static function canDeleteAny(): bool { return auth()->user()?->can('manage orders') ?? false; }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Wizard::make([
                Wizard\Step::make('Order Details')->schema([
                    Forms\Components\TextInput::make('order_number')->default('OR-' . random_int(100000, 999999))->disabled()->required(),
                    Forms\Components\Select::make('status')->options(self::getStatusOptions())->required()->default('pending'),
                    Forms\Components\Select::make('payment_status')->options(self::getPaymentStatusOptions())->required()->default('unpaid'),
                    Forms\Components\TextInput::make('shipping_total')->numeric()->required()->default(0),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ])->columns(2),
                Wizard\Step::make('Customer')->schema([
                    Forms\Components\Select::make('customer_id')
                        ->relationship('customer', 'name')
                        ->searchable()
                        ->required(),
                    Forms\Components\TextInput::make('customer_name')->required(),
                    Forms\Components\TextInput::make('customer_phone')->required(),
                    Forms\Components\TextInput::make('customer_email')->email(),
                    Forms\Components\Textarea::make('shipping_address')->required()->columnSpanFull(),
                ])->columns(2),
                Wizard\Step::make('Order Items')->schema([
                    Repeater::make('items')
                        ->relationship()
                        ->schema([
                            Forms\Components\Select::make('product_id')
                                ->label('Product')
                                ->options(Product::query()->pluck('name', 'id'))
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(fn($state, callable $set) => $set('unit_price', Product::find($state)?->price ?? 0)),
                            Forms\Components\TextInput::make('quantity')->numeric()->required()->default(1),
                            Forms\Components\TextInput::make('unit_price')->numeric()->required()->disabled(),
                        ])->columns(3),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
                Tables\Columns\BadgeColumn::make('status')->colors(self::getStatusColors())->sortable(),
                Tables\Columns\BadgeColumn::make('payment_status')->colors(self::getPaymentStatusColors())->sortable(),
                Tables\Columns\TextColumn::make('grand_total')->money('VND', true)->sortable(),
                Tables\Columns\TextColumn::make('created_at')->since()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(self::getStatusOptions()),
                Tables\Filters\SelectFilter::make('payment_status')->options(self::getPaymentStatusOptions()),
            ])
            ->actions([
                Tables\Actions\Action::make('invoice')
                    ->label('Invoice PDF')
                    ->url(fn (Order $record) => route('admin.orders.invoice', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->after(function (Order $record) {
                        $record->recalcTotals();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('export_xlsx')
                        ->label('Export XLSX')
                        ->action(function (\Illuminate\Support\Collection $records) {
                            $filename = 'orders-' . now()->format('Ymd-His') . '.xlsx';
                            $tempPath = storage_path('app/exports/' . $filename);
                            if (!is_dir(dirname($tempPath))) { @mkdir(dirname($tempPath), 0777, true); }

                            $writer = \OpenSpout\Writer\Common\Creator\WriterEntityFactory::createXLSXWriter();
                            $writer->openToFile($tempPath);
                            $writer->addRow(\OpenSpout\Writer\Common\Creator\WriterEntityFactory::createRowFromArray([
                                'Order #', 'Status', 'Payment', 'Customer', 'Phone', 'Subtotal', 'Tax', 'Shipping', 'Discount', 'Grand Total', 'Created At'
                            ]));
                            foreach ($records as $order) {
                                $writer->addRow(\OpenSpout\Writer\Common\Creator\WriterEntityFactory::createRowFromArray([
                                    $order->order_number,
                                    $order->status,
                                    $order->payment_status,
                                    $order->customer_name,
                                    $order->customer_phone,
                                    (float) $order->subtotal,
                                    (float) $order->tax_total,
                                    (float) $order->shipping_total,
                                    (float) $order->discount_total,
                                    (float) $order->grand_total,
                                    optional($order->created_at)->format('Y-m-d H:i:s'),
                                ]));
                            }
                            $writer->close();

                            return response()->download($tempPath)->deleteFileAfterSend(true);
                        }),
                    Tables\Actions\BulkAction::make('mark_paid')
                        ->label('Mark as Paid')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn (\Illuminate\Support\Collection $records) => $records->each->update(['payment_status' => 'paid'])),
                    Tables\Actions\BulkAction::make('mark_delivered')
                        ->label('Mark as Delivered')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn (\Illuminate\Support\Collection $records) => $records->each->update(['status' => 'delivered'])),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // ItemsRelationManager is now handled by a Repeater in the form
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['customer']);
    }

    // Helper methods for status options and colors
    public static function getStatusOptions(): array { return ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'packing' => 'Packing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled']; }
    public static function getPaymentStatusOptions(): array { return ['unpaid' => 'Unpaid', 'paid' => 'Paid', 'refunded' => 'Refunded']; }
    public static function getStatusColors(): array { return ['pending' => 'warning', 'confirmed' => 'primary', 'packing' => 'info', 'shipped' => 'info', 'delivered' => 'success', 'cancelled' => 'danger']; }
    public static function getPaymentStatusColors(): array { return ['unpaid' => 'warning', 'paid' => 'success', 'refunded' => 'danger']; }
}

