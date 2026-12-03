<?php

namespace App\Filament\Resources\MasterOptionResource\Pages;

use App\Filament\Resources\MasterOptionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMasterOption extends CreateRecord
{
    protected static string $resource = MasterOptionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
