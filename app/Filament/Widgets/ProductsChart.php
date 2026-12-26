<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\BarChartWidget;

class ProductsChart extends BarChartWidget
{
    protected static ?string $heading = 'عدد المنتجات في كل صنف';

    protected static ?int $sort = 2;

    protected static ?array $options = [
        'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
    ];

    protected function getData(): array
    {
        $categories = Category::withCount('products')->get();

        return [
            'datasets' => [
                [
                    'label' => 'المنتجات',
                    'data' => $categories->pluck('products_count')->toArray(),
                    'backgroundColor' => '#f59e0b',
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }
}
