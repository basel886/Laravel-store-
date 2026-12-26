<?php

namespace App\Filament\Widgets;

use App\Models\Admin\Product;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestProducts extends BaseWidget
{
    protected static ?string $heading = 'آخر المنتجات المضافة';

    protected static ?int $sort = 3;

    protected function getTableQuery(): Builder
    {
        return Product::query()->with('category')->latest('id')->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')->label('اسم المنتج'),
            Tables\Columns\TextColumn::make('category.name')->label('الصنف'),
            Tables\Columns\TextColumn::make('price')->label('السعر'),
        ];
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }
}
