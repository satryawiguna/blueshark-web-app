<?php

namespace App\Filament\Pages;

use App\Models\DailySalesReport as ModelsDailySalesReport;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class DailySalesReport extends Page implements HasTable
{
    use  InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.daily-sales-report';

    protected static ?string $navigationGroup = 'Report';

    protected static ?string $navigationLabel = 'Daily Sales Report';

    protected static ?int $navigationSort = 1;

    public function mount()
    {
        $this->month = now()->format('Y-m');
    }

    public function getTableRecordKey(Model $record): string
    {
        return $record->date;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ModelsDailySalesReport::query()
                    ->orderBy('date', 'asc')
            )
            ->columns([
                TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->dateTime('d M Y'),
                TextColumn::make('total_registration')
                    ->label('Total Registration')
                    ->formatStateUsing(fn($state) => number_format($state, 0))
                    ->alignCenter()
                    ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])),
                TextColumn::make('total_uploaded')
                    ->label('Uploaded')
                    ->formatStateUsing(fn($state) => number_format($state, 0))
                    ->alignCenter()
                    ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])),
                TextColumn::make('total_rejected')
                    ->label('Rejected')
                    ->formatStateUsing(fn($state) => number_format($state, 0))
                    ->alignCenter()
                    ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])),
                TextColumn::make('total_paid')
                    ->label('Paid')
                    ->formatStateUsing(fn($state) => number_format($state, 0))
                    ->alignCenter()
                    ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])),
                TextColumn::make('total_finished')
                    ->label('Finished')
                    ->formatStateUsing(fn($state) => number_format($state, 0))
                    ->alignCenter()
                    ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])),
                // TextColumn::make('total_wo_tax')
                //     ->label('Total Amt (w/o Tax)')
                //     ->alignRight()
                //     ->formatStateUsing(fn($state) => "RM" . number_format($state, 2))
                //     ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])->formatStateUsing(fn($state) => "RM" . number_format($state, 2))),
                // TextColumn::make('total_tax')
                //     ->label('Tax')
                //     ->alignRight()
                //     ->formatStateUsing(fn($state) => "RM" . number_format($state, 2))
                //     ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])->formatStateUsing(fn($state) => "RM" . number_format($state, 2))),
                // TextColumn::make('total_w_tax')
                //     ->label('Total Amt (w/ Tax)')
                //     ->alignRight()
                //     ->formatStateUsing(fn($state) => "RM" . number_format($state, 2))
                //     ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])->formatStateUsing(fn($state) => "RM" . number_format($state, 2))),
                // TextColumn::make('total_bike_sales_wo_tax')
                //     ->label('Bikes Sales (w/o Tax)')
                //     ->alignRight()
                //     ->formatStateUsing(fn($state) => "RM" . number_format($state, 2))
                //     ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])->formatStateUsing(fn($state) => "RM" . number_format($state, 2))),
                // TextColumn::make('total_bikes_quantity')
                //     ->label('Bikes Qty')
                //     ->formatStateUsing(fn($state) => number_format($state, 0))
                //     ->alignCenter()
                //     ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])),
                // TextColumn::make('total_accessories_sales_wo_tax')
                //     ->label('Accessories Sales (w/o Tax)')
                //     ->alignRight()
                //     ->formatStateUsing(fn($state) => "RM" . number_format($state, 2))
                //     ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])->formatStateUsing(fn($state) => "RM" . number_format($state, 2))),
            ])
            ->filters([
                DateRangeFilter::make('date')->label('Date')->defaultThisMonth()
                    ->modifyQueryUsing(
                        fn(Builder $query, ?Carbon $startDate, ?Carbon $endDate, $dateString) =>
                        $query->when(
                            !empty($dateString),
                            fn(Builder $query, $date): Builder =>
                            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                        )
                    )
                    ->indicateUsing(function (array $data): ?string {
                        if (!$data['date']) return null;

                        $startDate = Carbon::createFromFormat('d/m/Y', substr($data['date'], 0, 10))->startOfDay();
                        $endDate = Carbon::createFromFormat('d/m/Y', substr($data['date'], 13))->endOfDay();


                        return 'Date: ' . $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y');
                    }),
            ])
            ->paginated(50)
            ->striped()
            ->recordUrl(function (Model $record): string {

                return BikeDailySalesReport::getUrl() . '?date=' . $record->date->format('Y-m-d');
            });
    }
}
