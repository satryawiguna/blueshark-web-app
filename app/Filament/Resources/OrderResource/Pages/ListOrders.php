<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Exports\OrderExport;
use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;
use Malzariey\FilamentDaterangepickerFilter\Enums\DropDirection;
use Malzariey\FilamentDaterangepickerFilter\Fields\DateRangePicker;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make()->label('Add New Order'),

            // Action::make('download_excel')
            //     ->label('Download Excel')
            //     ->color('success')
            //     ->icon('heroicon-s-arrow-down-tray')
            //     ->form([
            //         DateRangePicker::make('date_range')->drops(DropDirection::AUTO)->defaultThisMonth()->required(),
            //         // Select::make('status')->options([
            //         //     '0' => 'Pending',
            //         //     '1' => 'Completed',
            //         //     'all' => 'All'
            //         // ])->default('all')->required(),
            //     ])
            //     ->action(
            //         function (array $data) {
            //             // Excel::download(new OrderExport(
            //             //     $data['date_range']
            //             //     // , $data['status']
            //             // ), 'Order Report.xlsx');

            //         }
            //     ),

            ExportAction::make()
                ->label('Download Excel')
                ->exports([
                    ExcelExport::make('table')
                        ->fromTable()
                        ->label('Download Excel')
                        ->withFilename('Order Report'),
                ])
                ->color('success')
                ->icon('heroicon-s-arrow-down-tray'),

            Actions\Action::make('Add New Order')
                ->icon('heroicon-s-plus')
                ->url('/admin/orders/pos')
                ->color('primary'),

        ];
    }
}
