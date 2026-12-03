<?php

namespace App\Filament\Pages;

use App\Exports\CompleteOrderReportExport;
use App\Models\CompletedOrderReport;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use Malzariey\FilamentDaterangepickerFilter\Enums\DropDirection;
use Malzariey\FilamentDaterangepickerFilter\Fields\DateRangePicker;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class CompleteOrderReport extends Page implements HasTable
{
    use  InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.complete-order-report';

    protected static ?string $navigationGroup = 'Report';

    protected static ?string $navigationLabel = 'Completed Order Report';

    protected static ?string $title = 'Completed Order Report';

    protected static ?int $navigationSort = 3;

    public function mount()
    {
        $this->month = now()->format('Y-m');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                CompletedOrderReport::query()
                    ->orderBy('date', 'asc')
            )
            ->columns([
                TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->dateTime('d M Y'),
                TextColumn::make('customer_name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_phone_no')
                    ->label('Customer Phone No')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('colour')
                    ->label('Colour')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('address')
                    ->label('Address')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('state')
                    ->label('State')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('postcode')
                    ->label('Postcode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('payment_mode')
                    ->label('Payment Mode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('payment_reference')
                    ->label('Transaction Referrence')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                DateRangeFilter::make('date')->label('Date')->defaultLastMonth()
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
            ->paginated()
            ->defaultPaginationPageOption(50)
            ->striped();
    }

    protected function getHeaderActions(): array
    {
        return [
            // Action::make('download_excel')
            //     ->label('Download Excel')
            //     ->color('success')
            //     ->icon('heroicon-s-arrow-down-tray')
            //     ->form([
            //         DateRangePicker::make('date_range')->drops(DropDirection::AUTO)->defaultThisMonth()->required(),
            //     ])
            //     ->action(
            //         fn(array $data) =>
            //         Excel::download(new CompleteOrderReportExport(
            //             $data['date_range']
            //         ), 'Completed Order Report.xlsx')
            //     ),
            ExportAction::make()
                ->label('Download Excel')
                ->exports([
                    ExcelExport::make('table')
                        ->fromTable()
                        ->label('Download Excel')
                        ->withFilename('Completed Order Report'),
                ])
                ->color('success')
                ->icon('heroicon-s-arrow-down-tray'),
        ];
    }
}
