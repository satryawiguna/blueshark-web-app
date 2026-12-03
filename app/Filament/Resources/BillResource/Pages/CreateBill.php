<?php

namespace App\Filament\Resources\BillResource\Pages;

use App\Filament\Resources\BillResource;
use App\Models\Bill;
use App\Services\QBillService;
use Filament\Resources\Pages\CreateRecord;

class CreateBill extends CreateRecord
{
    protected static string $resource = BillResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['code'] = self::generateBillCode();

        return $data;
    }

    private static function generateBillCode()
    {
        //check if code exists on database
        $code = 'BS' . strtoupper(substr(md5(uniqid()), 0, 6));

        $check_code = Bill::where('code', $code)->first();
        if($check_code){
            return self::generateBillCode();
        }

        return $code;
    }
}
