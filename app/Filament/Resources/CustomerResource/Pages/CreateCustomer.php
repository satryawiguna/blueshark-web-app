<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Filament\Resources\CustomerResource;
use App\Models\UserExtension;
use chillerlan\QRCode\QRCode;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

use function Laravel\Prompts\error;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $user = static::getModel()::create($data);
        if ($data['extension']['marii_cas_qr']) {
            try {
                $marii_cas_qr = (new QRCode())->readFromFile(public_path('storage/' . $data['extension']['marii_cas_qr']));

                $data['extension']['marii_cas_qr'] = (string)$marii_cas_qr;
            } catch (\Exception $e) {
                $data['extension']['marii_cas_qr'] = null;
                Log::error("===Failed to read Marii CAS QR Code===");
                Log::error($e->getMessage());
            }
        }

        $data['extension']['user_id'] = $user->id;
        $extension = UserExtension::create($data['extension']);

        return $user;
    }

    protected function getRedirectUrl(): string
    {
        return $this->previousUrl ?? $this->getResource()::getUrl('index');
    }
}
