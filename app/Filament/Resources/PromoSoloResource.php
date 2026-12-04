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
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;
use Jantinnerezo\LivewireAlert\Enums\Position;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class PromoSoloResource extends Resource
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
            ->defaultSort('id', 'desc')
            ->defaultPaginationPageOption(25)
            ->paginated([10, 25, 50, 100])
            ->deferLoading()
            ->heading('Total Record: ' . number_format(PromoSolo::count(), 0))
            ->columns([
                TextColumn::make('customer.name')->label('Name')->searchable()->sortable(),
                TextColumn::make('customer.phone_no')->label('Phone')->searchable()->sortable(),
                TextColumn::make('customer.extension.nric')->label('NRIC')->searchable()->sortable(),
                TextColumn::make('customer.extension.mariicas_qr_code')->label('MARiiCas Unique-Code')->searchable()->sortable()
                    ->formatStateUsing(fn(string $state): HtmlString => new HtmlString("<span class='copyable-code'>{$state}</span>"))
                    ->copyableState(fn(string $state): string => explode("-", $state)[1])
                    ->copyable()
                    ->copyMessage('Mariicas QR Code copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('marii_cas_approved')->label('MARiiCas Status')
                    ->badge()
                    ->color(function (string $state, $record) {
                        if ($record->marii_cas_approved == 1) {
                            return 'success';
                        } elseif ($record->marii_cas_approved == -1) {
                            return 'danger';
                        } elseif ($record->marii_cas_approved == 0) {
                            if ($record->has_upload_marii_cas == 1) {
                                return 'info';
                            } else {
                                return 'gray';
                            }
                        }
                    })
                    ->formatStateUsing(function (string $state, $record) {
                        if ($record->marii_cas_approved == 1) {
                            return 'Approved';
                        } elseif ($record->marii_cas_approved == -1) {
                            return 'Rejected';
                        } elseif ($record->marii_cas_approved == 0) {
                            if ($record->has_upload_marii_cas == 1) {
                                return 'Uploaded';
                            } else {
                                return 'Pending';
                            }
                        }
                    }),

                TextColumn::make('whatsapp')->label('Whatsapp')
                    ->html()
                    ->formatStateUsing(function (string $state): HtmlString {
                        return new HtmlString("
                        <a style='color:oklch(62.7% 0.194 149.214);' class='cursor-pointer hover:underline hover:text-green-600' href='https://wa.me/" . substr($state, 1) . "' target='_blank'>Send Whatsapp  </a>
                    ");
                    }),
                TextColumn::make('send_counter_offer')->label('Counteroffer')->sortable()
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
                TextColumn::make('payment_amount')->label('Amt Paid')
                    ->formatStateUsing(function ($state) {
                        return 'RM ' . number_format($state, 2);
                    })
                    ->alignRight(),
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
                TextColumn::make('channel_source')->label('Channel Source')->searchable()->sortable(),
            ])
            ->filters([
                SelectFilter::make('mariicas_status')->label('MARiiCas Status')
                    ->multiple()
                    ->options([
                        '0' => 'Pending',
                        '2' => 'Uploaded',
                        '1' => 'Approved',
                        '-1' => 'Rejected',
                    ])
                    // ->default(['0', '2', '1', '-1'])
                    ->query(function (Builder $query, array $data): Builder {
                        // dd(array_values($data['values']));
                        if (in_array('0', array_values($data['values']))) {
                            $query->when($data['values'], fn(Builder $query, $date): Builder => $query->orWhere('has_upload_marii_cas', "0"));
                        }

                        if (in_array('2', array_values($data['values']))) {
                            $query->when($data['values'], fn(Builder $query, $date): Builder => $query->orWhere('has_upload_marii_cas', "1")->where('marii_cas_approved', "0"));
                        }

                        if (in_array('1', array_values($data['values']))) {
                            $query->when($data['values'], fn(Builder $query, $date): Builder => $query->orWhere('marii_cas_approved', "1"));
                        }

                        if (in_array('-1', array_values($data['values']))) {
                            $query->when($data['values'], fn(Builder $query, $date): Builder => $query->orWhere('marii_cas_approved', "-1"));
                        }
                        // ->when(
                        //     $data['created_until'],
                        //     fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                        // );

                        return $query;
                    }),
                SelectFilter::make('send_counter_offer')->label('Sent Counteroffer')
                    ->options([
                        '0' => 'Not Sent',
                        '1' => 'Sent',
                    ]),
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
                // Tables\Actions\EditAction::make(),,
                ActionGroup::make([
                    Action::make('Customer Has Marii Cas')
                        ->label('Set Has Marii Cas')
                        ->action(function (PromoSolo $record) {
                            $record->update(['has_marii_cas_rebate' => 1]);
                        })
                        ->hidden(function (PromoSolo $record) {
                            return $record->has_marii_cas_rebate == 1;
                        })
                        ->requiresConfirmation('Are you sure you want to set Customer Has Marii Cas?'),
                    Action::make('Customer Does Not Has Marii Cas')
                        ->label('Set Not Have Marii Cas')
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
                            if ($order) {
                                $order->update([
                                    'marii_cas_rebate_amount' => env('PROMO_PAYABLE_AMOUNT', 278),
                                ]);

                                PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_MARIICAS_APPROVED);
                            }

                            Notification::make()
                                ->success()
                                ->title('Marii Cas Approved')
                                ->send();
                        })
                        ->hidden(function (PromoSolo $record) {
                            return in_array($record->marii_cas_approved, [1])  || $record->has_upload_marii_cas == 0;
                        }),
                    Action::make('Reject')
                        ->label('Reject Marii Cas')
                        ->color('danger')
                        ->requiresConfirmation('Are you sure you want to reject Marii Cas?')
                        ->action(function (PromoSolo $record) {
                            $record->update(['marii_cas_approved' => -1]);

                            $order = Order::find($record->order_id);
                            if ($order) {
                                $order->update([
                                    'marii_cas_rebate_amount' => 0,
                                ]);

                                PromoSoloBroadcastMessageJob::dispatch($order, PromoSolo::NOTI_MARIICAS_REJECTED);
                            }

                            Notification::make()
                                ->success()
                                ->title('Marii Cas Rejected')
                                ->send();
                        })
                        ->hidden(function (PromoSolo $record) {
                            return in_array($record->marii_cas_approved, [-1])  || $record->has_upload_marii_cas == 0;
                        }),
                    // Action::make('Pending')
                    //     ->label('Pending Marii Cas')
                    //     ->color('warning')
                    //     ->requiresConfirmation('Are you sure you want to pending this customer Marii Cas?')
                    //     ->action(function (PromoSolo $record) {
                    //         $record->update(['marii_cas_approved' => 0]);

                    //         Notification::make()
                    //             ->success()
                    //             ->title('MariiCas Approval changed to Pending')
                    //             ->send();
                    //     })
                    //     ->hidden(function (PromoSolo $record) {
                    //         return $record->marii_cas_approved == 0;
                    //     }),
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
                            return ($record->has_marii_cas_rebate != -1 && ($record->marii_cas_approved != -1 || $record->send_counter_offer == 1));
                        }),
                    ActionsDeleteAction::make()->color('danger')->icon(null),
                ])
                    ->tooltip('Actions'),
            ], position: ActionsPosition::BeforeColumns);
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
