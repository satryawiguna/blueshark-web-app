<?php

namespace App\Filament\Resources\BillResource\Pages;

use Filament\Actions;
use App\Filament\Resources\BillResource;
use App\Models\Bill;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListBills extends ListRecords
{
    protected static string $resource = BillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
