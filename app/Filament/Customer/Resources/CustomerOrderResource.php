<?php

namespace App\Filament\Customer\Resources;

use App\Filament\Customer\Resources\CustomerOrderResource\Pages;
use App\Filament\Customer\Resources\CustomerOrderResource\RelationManagers;
use App\Models\CustomerOrder;
use App\Models\Order;
use Carbon\Carbon;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ViewAction as ActionsViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Log;

class CustomerOrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'My Orders';
    protected static ?string $slug = 'my-orders';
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
            ->query(function (Order $query) {
                return $query->where('customer_id', auth()->user()?->id);
            })
            ->columns([
                TextColumn::make('order_number')->label('Order Number')->searchable()->sortable(),
                TextColumn::make('created_at')->label('Order Date')->formatStateUsing(fn(string $state): string => Carbon::parse($state)->format('d M Y'))->searchable()->sortable(),
                // TextColumn::make('customer.name')->label('Name')->searchable()->sortable(),
                // TextColumn::make('customer.phone_no')->label('Phone Number')->searchable()->sortable(),
                TextColumn::make('total_w_tax')->label('Total')->sortable()
                    ->formatStateUsing(fn(string $state): string => 'RM ' . number_format($state, 2)),
                TextColumn::make('payments.paymentAmount')->label('Payment')
                    ->badge()
                    ->default('Not Paid')
                    ->color(function (Order $record, string $state) {
                        $balance = 0;

                        if ($record->paymentAmount() > 0) {
                            $balance = round($record->paymentAmount() - $record->total_w_tax, 2);

                            if ($balance == 0) {
                                return 'success';
                            } else if ($balance > 0) {
                                return 'info';
                            } else {
                                return 'gray';
                            }
                        } else {
                            return 'danger';
                        }
                    })
                    ->formatStateUsing(function (Order $record, string $state) {
                        $balance = 0;

                        if ($record->paymentAmount() > 0) {
                            $balance = round($record->paymentAmount() - $record->total_w_tax, 2);

                            if ($balance == 0) {
                                return 'Fully Paid';
                            } else if ($balance > 0) {
                                return 'Overpaid';
                            } else {
                                return 'Partially Paid';
                            }
                        } else {
                            return 'Not Paid';
                        }
                    })
            ])
            ->filters([])
            ->actions([
                // Tables\Actions\EditAction::make(),
                ActionsViewAction::make()->color('primary'),
                Action::make('Print')
                    ->label('Print')
                    ->icon('heroicon-o-printer')
                    ->color('primary')
                    ->action(function (Order $record) {
                        try {
                            $filename = 'Solo1 Receipt |' . $record->order_number . '.pdf';

                            $filepath = storage_path('app/public/' . $filename);

                            if (file_exists($filepath)) {
                                unlink($filepath);
                            }

                            $receipt_url = generatePdfFromGotenberg(route('order-receipt', $record->id), $filename);

                            return redirect()->away($receipt_url);
                        } catch (\Throwable $th) {
                            Log::error("===== ERROR PRINTING RECEIPT ====");
                            Log::error($th->getMessage());

                            return Notification::make()
                                ->title('Error Printing Receipt')
                                ->danger()
                                ->send();
                        }
                    })
                // ->url(function (Order $record) {
                //     return route('print-order', ['id' => $record->id]);
                // })
                // ->openUrlInNewTab(),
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
            'index' => Pages\ListCustomerOrders::route('/'),
            'create' => Pages\CreateCustomerOrder::route('/create'),
            'view' => Pages\ViewCustomerOrder::route('/{record}'),
            'edit' => Pages\EditCustomerOrder::route('/{record}/edit'),
        ];
    }
}
