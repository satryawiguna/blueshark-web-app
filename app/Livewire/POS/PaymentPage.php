<?php

namespace App\Livewire\POS;

use Livewire\Component;
use Spatie\LivewireWizard\Components\StepComponent;

class PaymentPage extends StepComponent
{
    public function render()
    {
        return view('livewire.pos.payment-page');
    }

    public function stepInfo(): array
    {
        return [
            'label' => "Payment"
        ];
    }
}
