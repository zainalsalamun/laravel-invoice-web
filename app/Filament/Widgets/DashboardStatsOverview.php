<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Invoice;

class DashboardStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Customers', Customer::count())
                ->description('Active customers')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
            Stat::make('Total Services', Service::count())
                ->description('Available services')
                ->descriptionIcon('heroicon-m-swatch')
                ->color('success'),
            Stat::make('Total Invoices', Invoice::count())
                ->description('All time invoices')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
        ];
    }
}
