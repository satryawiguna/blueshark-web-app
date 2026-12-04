<?php

namespace App\Filament\Resources;

use App\Exports\OrderExport;
use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use App\Models\OrderWithPayment;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class OrderResource extends Resource
{
    protected static ?string $model = OrderWithPayment::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'Orders';

    protected static ?string $label = 'Orders';

    protected static ?int $navigationSort = 1;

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

            ->defaultSort('id', 'desc')
            ->defaultPaginationPageOption(25)
            ->paginated([10, 25, 50, 100])
            ->deferLoading()
            ->heading('Total Record: ' . number_format(OrderWithPayment::count(), 0))
            ->recordUrl(null)
            ->recordAction(null)
            ->columns([
                TextColumn::make('order_number')->label('Order Number')->searchable()->sortable(),
                TextColumn::make('customer_name')->label('Name')->searchable()->sortable(),
                TextColumn::make('customer_phone_no')->label('Phone Number')->searchable()->sortable(),
                TextColumn::make('total_w_tax')->label('Total W Tax (RM)')->sortable()
                    ->formatStateUsing(fn(string $state): string => number_format($state, 2)),
                // TextColumn::make('status')->label('Status')
                //     ->badge()
                //     ->color(function (Order $record, string $state) {
                //         switch ($record->status) {
                //             case -1:
                //                 return 'danger';
                //             case 0:
                //                 return 'info';
                //             case 1:
                //                 return 'success';
                //             default:
                //                 return 'gray';
                //         }
                //     })
                //     ->formatStateUsing(fn(string $state): string => $state == 0 ? 'Pending' : ($state == 1 ? 'Completed' : 'Cancelled')),
                TextColumn::make('payment_status')->label('Payment Status')
                    ->badge()
                    ->color(function (OrderWithPayment $record, string $state) {

                        switch ($state) {
                            case 'Fully Paid':
                                return 'success';
                            case 'Partially Paid':
                                return 'gray';
                            case 'Over Paid':
                                return 'info';
                            case 'Not Paid':
                                return 'danger';
                            default:
                                return 'gray';
                        }
                    })
            ])
            ->filters([
                // SelectFilter::make('status')
                //     ->label('Order Status')
                //     ->options([
                //         '0' => 'Pending',
                //         '1' => 'Completed',
                //         '-1' => 'Cancelled',
                //     ]),
                SelectFilter::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'Fully Paid' => 'Fully Paid',
                        'Partially Paid' => 'Partially Paid',
                        'Over Paid' => 'Over Paid',
                        'Not Paid' => 'Not Paid',
                    ]),

                DateRangeFilter::make('created_at')->label('Date'),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                ViewAction::make()->color('primary'),
                Action::make('Print')
                    ->label('Print')
                    ->icon('heroicon-o-printer')
                    ->color('primary')
                    ->action(function (OrderWithPayment $record) {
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
                // ->url(function (Order $record) {})
                // ->openUrlInNewTab()
                ,
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                // Action::make('download_excel')
                //     ->label('Download Excel')
                //     ->color('success')
                //     ->icon('heroicon-s-arrow-down-tray')
                //     ->action(
                //         function (array $data) {
                //             Excel::download(new OrderExport(), 'Order Report.xlsx');
                //         }
                //     ),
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
