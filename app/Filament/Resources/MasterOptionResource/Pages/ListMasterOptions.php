<?php

namespace App\Filament\Resources\MasterOptionResource\Pages;

use App\Filament\Resources\MasterOptionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterOptions extends ListRecords
{
    protected static string $resource = MasterOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
