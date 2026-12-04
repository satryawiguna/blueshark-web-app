<?php

namespace App\Filament\Customer\Resources\CustomerOrderResource\Pages;

use App\Filament\Customer\Resources\CustomerOrderResource;
use App\Filament\Resources\Customer\OrderResource;
use App\Models\MasterOption;
use App\Models\Order;
use App\Models\Payment;
use App\Supports\ApiRequest;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Split;
use Filament\Infolists\Components\Tabs;
use Filament\Infolists\Components\Tabs\Tab;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry\TextEntrySize;
use Filament\Support\Enums\FontWeight;

use Filament\Infolists\Components\Actions as ComponentsActions;
use Filament\Infolists\Components\Section;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\HtmlString;

class ViewCustomerOrder extends ViewRecord
{
    use ApiRequest;

    protected static string $resource = CustomerOrderResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Grid::make(1)->schema([
                    Split::make([
                        Tabs::make('Order Tabs')
                            ->schema([
                                Tab::make('Order')->schema(
                                    [
                                        Grid::make(4)->schema([
                                            TextEntry::make('created_at')->label('Order Date')
                                                ->dateTime('d M Y')->weight(FontWeight::Bold),
                                            TextEntry::make('order_number')->weight(FontWeight::Bold),
                                            TextEntry::make('status')->badge()->color(fn(Order $record, string $state) => $state ? 'success' : 'danger')->weight(FontWeight::Bold),
                                            TextEntry::make('payment')->label('Payment')
                                                ->badge()
                                                ->default('Not Paid')
                                                ->weight(FontWeight::Bold)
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
                                        ]),
                                        Grid::make(2)->schema([
                                            TextEntry::make('has_marii_cas_rebate')->label('Has Marii Cas Rebate')
                                                ->badge()
                                                ->weight(FontWeight::Bold)
                                                ->color(function (Order $record, string $state) {
                                                    return match ($state) {
                                                        "1" => 'success',
                                                        "-1" => 'danger',
                                                    };
                                                })
                                                ->formatStateUsing(function (Order $record, string $state) {
                                                    return match ($state) {
                                                        "1" => 'Yes',
                                                        "-1" => 'No',
                                                        default => '',
                                                    };
                                                }),
                                            TextEntry::make('marii_cas_rebate_amount')->label('Marii Cas Rebate Amount')
                                                ->weight(FontWeight::Bold)
                                                ->formatStateUsing(fn(string $state): string => 'RM ' . number_format($state, 2)),
                                        ]),
                                        Grid::make(3)->schema([
                                            TextEntry::make('total_discount')->label('Discount')
                                                ->weight(FontWeight::Bold)
                                                ->formatStateUsing(function (Order $record, string $state) {
                                                    $text = 'RM ' . number_format($state, 2);

                                                    if ($record->discount_type === 'PERCENTAGE') {
                                                        $text .= ' (' . $record->discount_value . '%)';
                                                    }

                                                    return $text;
                                                }),
                                            TextEntry::make('surcharge_amount_w_tax')->label('Surcharge')
                                                ->weight(FontWeight::Bold)
                                                ->formatStateUsing(function (Order $record, string $state) {
                                                    $text = 'RM ' . number_format($state, 2);

                                                    if ($record->surcharge_type === 'PERCENTAGE') {
                                                        $text .= ' (' . $record->surcharge_value . '%)';
                                                    }

                                                    return $text;
                                                }),
                                            TextEntry::make('surcharge_label')->label('Surcharge Label')->default('-')->weight(FontWeight::Bold),
                                            TextEntry::make('tax_rate')->label('Tax Rate')
                                                ->weight(FontWeight::Bold)
                                                ->formatStateUsing(fn(string $state): string => number_format($state, 0) . '%'),
                                            TextEntry::make('total_tax')->label('Tax Amount')
                                                ->weight(FontWeight::Bold)
                                                ->formatStateUsing(fn(string $state): string => 'RM ' . number_format($state, 2)),
                                            TextEntry::make('total_w_tax')->label('Total Amount')
                                                ->weight(FontWeight::Bold)
                                                ->formatStateUsing(fn(string $state): string => 'RM ' . number_format($state, 2)),
                                            TextEntry::make('remarks')->label('Remarks')->default('-')->columnSpanFull()->weight(FontWeight::Bold),
                                        ]),
                                    ]
                                ),
                                Tab::make('Bike')->schema([
                                    RepeatableEntry::make('bikes')->label('')->schema([
                                        Grid::make(5)->schema([
                                            TextEntry::make('name')->label('Name')->weight(FontWeight::Bold),
                                            TextEntry::make('code')->label('Code')->default('-')->weight(FontWeight::Bold)
                                                ->formatStateUsing(fn(string $state): string => strtoupper($state) ?? '-'),
                                            TextEntry::make('colour')->label('Colour')->weight(FontWeight::Bold)
                                                ->formatStateUsing(fn(string $state): string => ucwords(MasterOption::find($state)?->option_value ?? '-')),
                                            TextEntry::make('quantity')->label('Quantity')->weight(FontWeight::Bold),
                                            TextEntry::make('price')->label('Price')->weight(FontWeight::Bold)
                                                ->formatStateUsing(fn(string $state): string => 'RM ' . number_format($state, 2)),
                                        ]),
                                        Grid::make(5)->schema([
                                            TextEntry::make('vin_number')->label('VIN Number')->weight(FontWeight::Bold)->default('-'),
                                            TextEntry::make('plate_number')->label('Plate Number')->weight(FontWeight::Bold)->default('-'),
                                            TextEntry::make('description')->label('Description')->default('-')->weight(FontWeight::Bold),
                                        ])
                                    ])
                                ]),
                                Tab::make('Payment')->schema([
                                    RepeatableEntry::make('payments')->label('')->schema([
                                        Grid::make(2)->schema([
                                            TextEntry::make('amount')->label('')
                                                ->formatStateUsing(function (Payment $record, string $state) {
                                                    $payment_info = Carbon::parse($record->created_at)->format('d M Y | H:i') . ' [' . $record->paymentMode?->name . ']';
                                                    $html = "
                                                    <p class='text-lg font-bold'>RM " . number_format($state, 2) . "</p>
                                                    <p>" . $payment_info . "</p>
                                                    <p>" . $record->payment_reference . "</p>
                                                    ";

                                                    return new HtmlString($html);
                                                }),
                                            TextEntry::make('status')->label('')->color('success')
                                                ->formatStateUsing(fn(string $state): string => "Paid")
                                                ->alignment(Alignment::End)
                                                ->weight(FontWeight::SemiBold)
                                                ->hidden(function (Payment $record) {
                                                    return $record->refunded_at || $record->status == 1;
                                                }),
                                            TextEntry::make('status')->label('')->color('danger')
                                                ->formatStateUsing(fn(string $state): string => "Refunded")
                                                ->alignment(Alignment::End)
                                                ->weight(FontWeight::SemiBold)
                                                ->hidden(function (Payment $record) {
                                                    return !$record->refunded_at || $record->status != -1;
                                                }),
                                            TextEntry::make('refunded_at')->label('')
                                                ->formatStateUsing(function (Payment $record, string $state) {
                                                    $html = "
                                                    <p>Refunded :</p>
                                                    <p>" . Carbon::parse($state)->format('d M Y | H:i') . "</p>
                                                    <p>" . $record->refundedBy?->name . "</p>
                                                    <p>" . $record->refundSuccess?->pay_server_refund_trans_reference . "</p>
                                                    <p>" . $record->refund_reason . "</p>
                                                    ";

                                                    return new HtmlString($html);
                                                })->hidden(function (Payment $record) {
                                                    return !$record->refunded_at || $record->status != -1;
                                                }),
                                        ]),
                                    ])->grid(1)
                                ])
                            ]),
                        Section::make('Customer Details')
                            ->schema([
                                TextEntry::make('customer.name')
                                    ->label('Name')
                                    ->weight(FontWeight::Bold)
                                    ->color('primary'),
                                TextEntry::make('customer.phone_no')
                                    ->label('Phone Number')
                                    ->weight(FontWeight::Bold)
                                    ->color('primary'),
                                TextEntry::make('customer.extension.nric')
                                    ->label('NRIC')
                                    ->weight(FontWeight::Bold)
                                    ->color('primary'),
                            ])
                            ->grow(false),
                    ])
                        ->from('md')

                ])
            ]);
    }
}
