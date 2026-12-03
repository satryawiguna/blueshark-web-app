<?php

namespace App\Livewire;

use App\Livewire\Subscribe\Battery\SubsDetailPage;
use App\Livewire\Subscribe\CustomerPage;
use Livewire\Component;
use Spatie\LivewireWizard\Components\WizardComponent;

class SubscribeBatteryWizard extends WizardComponent
{
    public function steps(): array
    {
        return [
            CustomerPage::class,
            SubsDetailPage::class
        ];
    }
}
