<?php

namespace App\Livewire;

use App\Filament\Pages\POS;
use App\Livewire\POS\CustomerPage;
use App\Livewire\POS\ItemPage;
use App\Livewire\POS\PaymentPage;
use Illuminate\Support\Collection;
use Livewire\Component;
use Spatie\LivewireWizard\Components\WizardComponent;

class OrderWizard extends WizardComponent
{
    public function steps(): array
    {
        return [
            CustomerPage::class,
            ItemPage::class,
            PaymentPage::class
        ];
    }
}
