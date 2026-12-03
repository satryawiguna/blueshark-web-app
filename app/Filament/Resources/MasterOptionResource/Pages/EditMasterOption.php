<?php

namespace App\Filament\Resources\MasterOptionResource\Pages;

use App\Filament\Resources\MasterOptionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMasterOption extends EditRecord
{
    protected static string $resource = MasterOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
