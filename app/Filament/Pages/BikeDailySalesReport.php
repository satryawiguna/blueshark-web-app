<?php

namespace App\Filament\Pages;

use App\Models\OrderBikeDetails;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Http\Request;

class BikeDailySalesReport extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.bike-daily-sales-report';

    protected static bool $shouldRegisterNavigation = false;

    public ?string $date;

    public function mount(Request $request): void
    {
        $this->date = $request->date;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                OrderBikeDetails::query()->whereDate('created_at', $this->date)
            )
            ->columns([
                TextColumn::make('order.order_number')
                    ->label('Order Number')
                    ->searchable(),
                TextColumn::make('code')
                    ->label('Bike Product Code')
                    ->searchable(),
                TextColumn::make('total_wo_tax')
                    ->label('Amount (w/o Tax)')
                    ->formatStateUsing(fn($state) => "RM" . number_format($state, 2)),
                TextColumn::make('total_tax')
                    ->label('Tax')
                    ->formatStateUsing(fn($state) => "RM" . number_format($state, 2)),
                TextColumn::make('total_w_tax')
                    ->label('Amount (w/ Tax)')
                    ->formatStateUsing(fn($state) => "RM" . number_format($state, 2)),
                TextColumn::make('vin_number')
                    ->label('VIN')
                    ->default('-')
                    ->searchable(),
                TextColumn::make('order.status')
                    ->label('Order Status')
                    ->badge()
                    ->alignCenter()
                    ->searchable(),
            ])
            ->filters([
                // DateRangeFilter::make('date')->label('Date')->defaultThisMonth()
                //     ->modifyQueryUsing(
                //         fn(Builder $query, ?Carbon $startDate, ?Carbon $endDate, $dateString) =>
                //         $query->when(
                //             !empty($dateString),
                //             fn(Builder $query, $date): Builder =>
                //             $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                //         )
                //     )
                //     ->indicateUsing(function (array $data): ?string {
                //         if (!$data['date']) return null;

                //         $startDate = Carbon::createFromFormat('d/m/Y', substr($data['date'], 0, 10))->startOfDay();
                //         $endDate = Carbon::createFromFormat('d/m/Y', substr($data['date'], 13))->endOfDay();


                //         return 'Date: ' . $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y');
                //     }),
            ])
            ->defaultPaginationPageOption(50)
            ->striped();
    }

    public function getSubheading(): ?string
    {
        $total_w_tax = OrderBikeDetails::whereDate('created_at', $this->date)->sum('total_w_tax');

        return "Date: " . Carbon::parse($this->date)->format('d M Y') . " | RM" . number_format($total_w_tax, 2);
    }
}
