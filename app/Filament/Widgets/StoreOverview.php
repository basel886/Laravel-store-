<?php

namespace App\Filament\Widgets;

use App\Models\Admin\Product;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class StoreOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getCards(): array
    {
        return [
            Card::make('عدد المنتجات', Product::count())
                ->description('كل المنتجات في المتجر')
                ->color('primary'),
            Card::make('عدد الأصناف', Category::count())
                ->description('كل الأصناف في المتجر')
                ->color('success'),
            Card::make('إجمالي الكميات', Product::sum('quantity'))
                ->description('مجموع القطع في المخزون')
                ->color('warning'),
        ];
    }
}
