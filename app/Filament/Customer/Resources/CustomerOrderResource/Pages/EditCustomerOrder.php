<?php

namespace App\Filament\Customer\Resources\CustomerOrderResource\Pages;

use App\Filament\Customer\Resources\CustomerOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustomerOrder extends EditRecord
{
    protected static string $resource = CustomerOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
