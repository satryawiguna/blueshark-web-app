<?php

namespace App\Filament\Resources\PromoSoloResource\Pages;

use App\Exports\PromoSoloExport;
use App\Filament\Resources\PromoSoloResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;
use Malzariey\FilamentDaterangepickerFilter\Enums\DropDirection;
use Malzariey\FilamentDaterangepickerFilter\Fields\DateRangePicker;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class ListPromoSolos extends ListRecords
{
    protected static string $resource = PromoSoloResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
            Action::make('download_excel')
                ->label('Download Excel')
                ->color('success')
                ->icon('heroicon-s-arrow-down-tray')
                ->form([
                    DateRangePicker::make('date_range')->drops(DropDirection::AUTO)->defaultThisMonth()->required(),
                    // Select::make('status')->options([
                    //     '0' => 'Pending',
                    //     '1' => 'Completed',
                    //     'all' => 'All'
                    // ])->default('all')->required(),
                ])
                ->action(
                    fn(array $data) =>
                    Excel::download(new PromoSoloExport(
                        $data['date_range']
                        // , $data['status']
                    ), 'Promo Solo Report.xlsx')
                ),
            // ExportAction::make()
            //     ->label('Download Excel')
            //     ->exports([
            //         ExcelExport::make('table')
            //             ->fromTable()
            //             ->label('Download Excel')
            //             ->withFilename('Promo Solo Report'),
            //     ])
            //     ->color('success')
            //     ->icon('heroicon-s-arrow-down-tray'),
        ];
    }
}
