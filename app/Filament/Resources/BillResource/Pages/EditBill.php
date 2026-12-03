<?php

namespace App\Filament\Resources\BillResource\Pages;

use App\Filament\Resources\BillResource;
use App\Models\Bill;
use App\Services\QBillService;
use Filament\Resources\Pages\EditRecord;

class EditBill extends EditRecord
{
    protected static string $resource = BillResource::class;

    protected function handleRecordUpdate($record, array $data): Bill
    {
        $service = app(QBillService::class);
        $response = $service->updateBill($record->bill_code, $data);

        return new Bill($response['data'] ?? []);
    }

    protected function handleRecordDeletion($record): void
    {
        $service = app(QBillService::class);
        $service->deleteBill($record->bill_code);
    }
}
