<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalRevenue = Order::where('payment_status', 'paid')->sum('grand_total');
        $totalCustomers = Customer::count();
        $totalOrders = Order::count();

        return [
            Stat::make('Total Revenue', number_format($totalRevenue) . ' VND')
                ->description('All time revenue')
                ->color('success'),
            Stat::make('Total Customers', $totalCustomers)
                ->description('All time customers')
                ->color('primary'),
            Stat::make('Total Orders', $totalOrders)
                ->description('All time orders')
                ->color('info'),
        ];
    }
}

