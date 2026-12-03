<?php

namespace App\Filament\Pages;

use App\Models\PromotionTrackingReport as ModelsPromotionTrackingReport;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class PromotionTrackingReport extends Page implements HasTable
{
    use  InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.promotion-tracking-report';

    protected static ?string $navigationGroup = 'Report';

    protected static ?string $navigationLabel = 'Promotion Tracking Report';

    protected static ?int $navigationSort = 2;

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
                ModelsPromotionTrackingReport::query()
                    ->orderBy('date', 'asc')
            )
            ->columns([
                TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->dateTime('d M Y'),
                TextColumn::make('total_registration')
                    ->label('Total Registration')
                    ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])),
                TextColumn::make('total_wo_tax')
                    ->label('Total Registration (Amt w/o Tax) (RM)')
                    ->alignRight()
                    ->formatStateUsing(fn($state) => number_format($state, 2))
                    ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])->formatStateUsing(fn($state) => "RM" . number_format($state, 2))),
                TextColumn::make('total_bikes_quantity')
                    ->label('Total Bikes')
                    ->formatStateUsing(fn($state) => number_format($state, 0))
                    ->alignCenter()
                    ->summarize(Sum::make()->label('')->extraAttributes(['class' => 'font-bold text-black'])),
                TextColumn::make('source')
                    ->label('Source')
                    ->getStateUsing(function ($record) {
                        $html = "<p>
                        MyMesra Website : " . $record->mymesra_website . "<br>
                        Setel App : " . $record->setel_app . "
                        </p>";
                        return new HtmlString($html);
                    }),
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
        // ->recordUrl(function (Model $record): string {

        //     return BikeDailySalesReport::getUrl() . '?date=' . $record->date->format('Y-m-d');
        // });
    }

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->label('Download Excel')
                ->exports([
                    ExcelExport::make('table')
                        ->fromTable()
                        ->label('Download Excel')
                        ->withFilename('Promotion Tracking Report'),
                ])
                ->color('success')
                ->icon('heroicon-s-arrow-down-tray'),
        ];
    }
}
