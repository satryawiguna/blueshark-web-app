<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PromoSoloResource\Pages;
use App\Filament\Resources\PromoSoloResource\RelationManagers;
use App\Jobs\PromoSoloBroadcastMessageJob;
use App\Jobs\PushOrderNotificationJob;
use App\Models\Order;
use App\Models\OrderBikeDetails;
use App\Models\PromoSolo;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\DeleteAction as ActionsDeleteAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class PromoSoloOldResource extends Resource
{
    protected static ?string $model = PromoSolo::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Promotion';

    protected static ?string $navigationLabel = 'Solo';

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
            ->defaultPaginationPageOption(25)
            ->columns([
                TextColumn::make('customer.name')->label('Name')->searchable()->sortable(),
                TextColumn::make('customer.phone_no')->label('Phone Number')->searchable()->sortable(),
                TextColumn::make('customer.extension.nric')->label('NRIC')->searchable()->sortable(),

                TextColumn::make('customer.extension.mariicas_qr_code')->label('Mariicas')->searchable()->sortable()
                    ->formatStateUsing(fn(string $state): HtmlString => new HtmlString("<span class='copyable-code'>{$state}</span>"))
                    ->copyableState(fn(string $state): string => explode("-", $state)[1])
                    ->copyable()
                    ->copyMessage('Mariicas QR Code copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('channel_source')->label('Channel Source')->searchable()->sortable(),
                TextColumn::make('has_marii_cas_rebate')->label('Has Marii Cas Rebate')->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        "1" => 'success',
                        "-1" => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        "1" => 'Yes',
                        "-1" => 'No',
                        default => '',
                    }),
                TextColumn::make('marii_cas_approved')->label('Marii Cas Approved')->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        "1" => 'success',
                        "-1" => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        "1" => 'Approved',
                        "-1" => 'Rejected',
                        default => '',
                    }),
                TextColumn::make('customer_agreement')->label('Customer Agreement')->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        "1" => 'success',
                        "-1" => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        "1" => 'Agreed',
                        "-1" => 'Disagreed',
                        default => '',
                    }),
                TextColumn::make('send_counter_offer')->label('Counter Offer Sent')->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        "1" => 'success',
                        "-1" => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        "1" => 'Sent',
                        "-1" => 'Not Sent',
                        default => '',
                    }),
                TextColumn::make('status')->label('Status')->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        "1" => 'success',
                        "-1" => 'danger',
                        "0" => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        "1" => 'Finished',
                        "-1" => 'Cancelled',
                        default => 'Not Finished',
                    }),
                TextColumn::make('created_at')->label('Date Time')->dateTime('d M Y | H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options([
                        '1' => 'Finished',
                        '-1' => 'Cancelled',
                        '0' => 'Not Finished',
                    ]),
                SelectFilter::make('channel_source')->label('Channel Source')
                    ->options([
                        "MyMesra website" => "MyMesra website",
                        "Setel app" => "Setel app",
                    ]),
                DateRangeFilter::make('created_at')->label('Date'),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Action::make('Whatsapp')
                    ->label('Whatsapp')
                    ->color('success')
                    ->url(function (PromoSolo $record) {
                        return 'https://wa.me/' . substr($record->customer?->phone_no, 1);
                    })
                    ->openUrlInNewTab(),
                ActionsDeleteAction::make()->color('danger')->icon(null),
                ActionGroup::make([
                    // ViewAction::make('View')->icon(null),
                    Action::make('Customer Has Marii Cas')
                        ->label('Customer Has Marii Cas')
                        ->action(function (PromoSolo $record) {
                            $record->update(['has_marii_cas_rebate' => 1]);
                        })
                        ->hidden(function (PromoSolo $record) {
                            return $record->has_marii_cas_rebate == 1;
                        })
                        ->requiresConfirmation('Are you sure you want to set Customer Has Marii Cas?'),
                    Action::make('Customer Does Not Has Marii Cas')
                        ->label('Customer Does Not Has Marii Cas')
                        ->action(function (PromoSolo $record) {
                            $record->update(['has_marii_cas_rebate' => -1]);
                        })
                        ->hidden(function (PromoSolo $record) {
                            return $record->has_marii_cas_rebate == -1;
                        })
                        ->requiresConfirmation('Are you sure you want to set Customer Does Not Has Marii Cas?'),
                    Action::make('View Marii Cas QR')
                        ->label('View Marii Cas QR File')
                        ->color('info')
                        ->url(function (PromoSolo $record) {
                            return asset('storage/' . $record->customer?->extension?->marii_cas_qr_file);
                        })
                        ->openUrlInNewTab()
                        ->hidden(function (PromoSolo $record) {
                            return !$record->customer?->extension?->marii_cas_qr_file || $record->has_marii_cas_rebate == -1;
                        }),
                    Action::make('Approve')
                        ->label('Approve Marii Cas')
                        ->color('success')
                        ->requiresConfirmation('Are you sure you want to approve Marii Cas?')
                        ->action(function (PromoSolo $record) {
                            $record->update(['marii_cas_approved' => 1]);

                            $order = Order::find($record->order_id);
                            $order->update([
                                'marii_cas_rebate_amount' => env('PROMO_PAYABLE_AMOUNT', 278),
                            ]);

                            Notification::make()
                                ->success()
                                ->title('Marii Cas Approved')
                                ->send();

                            PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_MARIICAS_APPROVED);
                        })
                        ->hidden(function (PromoSolo $record) {
                            return in_array($record->marii_cas_approved, [1]) || $record->has_marii_cas_rebate != 1 || !$record->customer?->extension?->marii_cas_qr_file;
                        }),
                    Action::make('Reject')
                        ->label('Reject Marii Cas')
                        ->color('danger')
                        ->requiresConfirmation('Are you sure you want to reject Marii Cas?')
                        ->action(function (PromoSolo $record) {
                            $record->update(['marii_cas_approved' => -1, 'has_upload_marii_cas' => 0]);

                            $order = Order::find($record->order_id);
                            $order->update([
                                'marii_cas_rebate_amount' => 0,
                            ]);

                            Notification::make()
                                ->success()
                                ->title('Marii Cas Rejected')
                                ->send();

                            PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_MARIICAS_REJECTED);
                        })
                        ->hidden(function (PromoSolo $record) {
                            return in_array($record->marii_cas_approved, [-1]) || $record->has_marii_cas_rebate != 1 || !$record->customer?->extension?->marii_cas_qr_file;
                        }),
                    Action::make('Send Counter Offer')
                        ->label('Send Counter Offer')
                        ->color('warning')
                        ->requiresConfirmation('Are you sure you want to send counter offer?')
                        ->action(function (PromoSolo $record) {
                            $record->update(['send_counter_offer' => 1]);

                            Notification::make()
                                ->success()
                                ->title('Counter Offer Sent')
                                ->send();
                        })
                        ->hidden(function (PromoSolo $record) {
                            return ($record->has_marii_cas_rebate != 0 && ($record->has_marii_cas_rebate == 1 && $record->marii_cas_approved == 1) && $record->send_counter_offer == 1);
                        }),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // BulkAction::make('Customer have Marii Cas')
                    //     ->label('Customer have Marii Cas')
                    //     ->action(function (Collection $records) {
                    //         $records->each->update(['has_marii_cas_rebate' => 1]);

                    //         Notification::make()
                    //             ->success()
                    //             ->title('Success set Customers have Marii Cas')
                    //             ->send();
                    //     })
                    //     ->requiresConfirmation('Are you sure you want to set these Customers have Marii Cas?'),
                    // BulkAction::make('Customer Does Not have Marii Cas')
                    //     ->label('Customer Does Not have Marii Cas')
                    //     ->action(function (Collection $record) {
                    //         $record->each->update(['has_marii_cas_rebate' => -1]);

                    //         Notification::make()
                    //             ->success()
                    //             ->title('Success set Customers Does Not have Marii Cas')
                    //             ->send();
                    //     })
                    //     ->requiresConfirmation('Are you sure you want to set Customer Does Not Has Marii Cas?'),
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
            'index' => Pages\ListPromoSolos::route('/'),
            'create' => Pages\CreatePromoSolo::route('/create'),
            // 'edit' => Pages\EditPromoSolo::route('/{record}/edit'),
        ];
    }
}
