<?php

namespace App\Filament\Resources\Customer;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'My Orders';
    protected static ?int $navigationSort = 1;

    protected static bool $shouldSkipAuthorization = true;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')->label('Order Number')->searchable()->sortable(),
                TextColumn::make('customer.name')->label('Name')->searchable()->sortable(),
                TextColumn::make('customer.phone_no')->label('Phone Number')->searchable()->sortable(),
                TextColumn::make('total_w_tax')->label('Total W Tax')->sortable()
                    ->formatStateUsing(fn(string $state): string => 'RM ' . number_format($state, 2)),
                TextColumn::make('payments.amount')->label('Payment')->sortable()
                    ->badge()
                    ->default('Not Paid')
                    ->color(function (Order $record, string $state) {
                        $balance = $record->total_w_tax;

                        if ($record->payments()->count() > 0) {
                            $balance = $record->paymentAmount() - $record->total_w_tax;
                        }

                        if ($balance == 0) {
                            return 'success';
                        } else if ($balance < 0) {
                            return 'info';
                        } else if ($balance == $record->total_w_tax) {
                            return 'danger';
                        } else {
                            return 'gray';
                        }
                    })
                    ->formatStateUsing(function (Order $record, string $state) {
                        $balance = $record->total_w_tax;

                        if ($record->payments()->count() > 0) {
                            $balance = round($record->paymentAmount() - $record->total_w_tax, 2);
                        }

                        if ($balance == 0) {
                            return 'Fully Paid';
                        } else if ($balance < 0) {
                            return 'Overpaid';
                        } else if ($balance == $record->total_w_tax) {
                            return 'Not Paid';
                        } else {
                            return 'Partially Paid';
                        }
                    })
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'pos' => Pages\PosCreateOrder::route('/pos'),
        ];
    }
}
