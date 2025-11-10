<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('recalculate')
                ->label('Recalculate Totals')
                ->action(function (Order $record) {
                    $record->recalcTotals();
                    $this->notify('success', 'Totals recalculated');
                }),
            Actions\DeleteAction::make(),
        ];
    }
}

