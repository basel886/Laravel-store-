<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'الأصناف';

    protected static ?string $modelLabel = 'صنف';

    protected static ?string $pluralModelLabel = 'الأصناف';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('اسم الصنف')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('#')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('اسم الصنف')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('products_count')->label('عدد المنتجات')->counts('products')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('تاريخ الإضافة')->date('Y-m-d')->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(fn ($action, $record) => static::stopIfHasProducts($action, $record)),
            ])
            ->bulkActions([]);
    }

    // لا يمكن حذف صنف يحتوي على منتجات
    public static function stopIfHasProducts($action, Category $record): void
    {
        if ($record->products()->exists()) {
            Notification::make()
                ->danger()
                ->title('لا يمكن حذف صنف يحتوي على منتجات')
                ->send();

            $action->cancel();
        }
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
