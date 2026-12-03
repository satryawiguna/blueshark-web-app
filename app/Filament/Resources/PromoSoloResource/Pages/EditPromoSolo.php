<?php

namespace App\Filament\Resources\PromoSoloResource\Pages;

use App\Filament\Resources\PromoSoloResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPromoSolo extends EditRecord
{
    protected static string $resource = PromoSoloResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
