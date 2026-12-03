<?php

namespace App\Filament\Pages;

use App\Models\BroadcastSetting as BroadcastSettingModel;
use App\Models\Role;
use Filament\Pages\Page;
use App\Services\BroadcastService;
use App\Services\BroadcastServiceProviders\WhatsApp\YCloud;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Forms\Components;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

// class BroadcastSetting extends Page
// {
//     use HasPageShield;

//     protected static ?string $navigationIcon = 'heroicon-o-document-text';

//     protected static string $view = 'filament.pages.broadcast-setting';

//     protected static ?array $providers = [
//         'WhatsApp' => 'WhatsApp',
//         'Sms' => 'SMS',
//         'Chat' => 'Chat',
//     ];

//     public ?array $data = [
//         'type' => 'WhatsApp',
//         'provider' => 'YCloud',
//     ];

//     public function mount()
//     {
//         // Make sure the public directory for image(s) exists.
//         Storage::disk('public')->makeDirectory('assets/img/broadcast/header');

//         $this->resetAndLoadSetting(true);
//     }

//     protected function resetAndLoadSetting($default = false)
//     {
//         $this->data['templates'] = [];

//         $setting = null;
//         if (true === $default)
//             $setting = BroadcastSettingModel::where('is_active', 1)->whereIn('type', array_keys(self::$providers))->first();

//         if (null === $setting)
//             $setting = BroadcastSettingModel::where('type', $this->data['type'])->where('provider', $this->data['provider'])->first();

//         if ($setting) {
//             $this->data = $setting->toArray() + $setting->configuration;
//             unset($this->data['configuration']);
//         }

//         $this->form->fill($this->data);
//     }

//     public function form(Form $form): Form
//     {
//         return $form->schema([
//             Section::make()
//                 ->schema([
//                     Grid::make(2)->schema([
//                         Select::make('type')
//                             ->label('Type')
//                             ->options(self::$providers)
//                             ->default('WhatsApp')
//                             ->selectablePlaceholder(fn() => false)
//                             ->live(),

//                         Select::make('provider')
//                             ->label('Provider')
//                             ->options($this->getProviderByType($this->data['type']))
//                             ->default($this->data['provider'])
//                             ->disabled(fn($get): bool => empty($this->data['type']))
//                             ->selectablePlaceholder(fn() => false)
//                             ->live(),
//                     ]),

//                     Grid::make(3)->schema([
//                         TextInput::make('waba_id')->label('Bussiness Account ID')->required(),
//                         TextInput::make('api_url')->label('API URL')->required()->url(),
//                         TextInput::make('api_key')->label('API Key')->required(),
//                     ])
//                         ->visible(fn($record, $get): bool => $this->isWhatsAppYCloud()),

//                     Grid::make(3)->schema([
//                         TextInput::make('sid_account')->label(__('message.account_sid'))->required(),
//                         TextInput::make('auth_token')->label(__('message.auth_token'))->required(),
//                         TextInput::make('credit_balance')
//                             ->label(__('message.sms_credit_balance'))
//                             ->default('Unlimited')
//                             ->readonly(),
//                     ])
//                         ->visible(fn($record, $get) => 'Sms' === $this->data['type']),

//                     Grid::make(3)->schema([
//                         Checkbox::make('is_active')->label('Is Active'),
//                         Checkbox::make('sync_to_ycloud')->label('Sync to YCloud')
//                             ->visible(fn($record, $get): bool => $this->isWhatsAppYCloud()),
//                     ]),
//                 ]),

//             Section::make('Setting')
//                 ->collapsible()
//                 ->schema([
//                     Repeater::make('templates')->schema([
//                         Grid::make(3)->schema([
//                             Select::make('event')
//                                 ->label('Event')
//                                 ->options(BroadcastService::EVENT_LISTENERS)
//                                 ->disableOptionsWhenSelectedInSiblingRepeaterItems()
//                                 ->required(),
//                             Hidden::make('last_update'),
//                         ]),

//                         Grid::make(3)->schema([
//                             Select::make('broadcast_group')
//                                 ->label('Broadcast Group')
//                                 ->options([
//                                     'customer' => 'Customer',
//                                     'Roles' => Role::pluck('name', 'name')->toArray(),
//                                 ])
//                                 ->required(),
//                             Hidden::make('last_update'),
//                         ]),

//                         Grid::make(3)->schema([
//                             FileUpload::make('header_image')
//                                 ->label('Header Image')
//                                 ->disk('public')
//                                 ->directory('assets/img/broadcast/header'),
//                         ])
//                             ->visible(fn($record, $get): bool => $this->isWhatsAppYCloud()),

//                         Grid::make(1)->schema([
//                             ViewField::make('message')
//                                 ->label('Message')
//                                 ->view('forms.components.broadcast-message')
//                                 ->viewData([
//                                     'formatters' => [
//                                         '{{name}}' => 'Customer Name',
//                                         '{{order_date}}' => 'Order Date',
//                                         '{{total}}' => 'Total',
//                                         '{{discount}}' => 'Discount',
//                                         '{{paid}}' => 'Paid',
//                                         '{{status}}' => 'Status',
//                                         '{{order_number}}' => 'Order Number',
//                                         '{{current_time}}' => 'Current Time',
//                                         '{{admin_name}}' => 'Admin Name',
//                                         '{{access_token_url}}' => 'Access Token URL',
//                                     ],
//                                 ]),
//                         ]),

//                         Grid::make(2)->schema([
//                             TextInput::make('footer')->label('Footer'),
//                         ])
//                             ->visible(fn($record, $get): bool => $this->isWhatsAppYCloud()),

//                         Repeater::make('buttons')->schema([
//                             Grid::make(2)->schema([
//                                 Select::make('type')
//                                     ->label('Type')
//                                     ->options(YCloud::BUTTON_TYPES)
//                                     ->disableOptionsWhenSelectedInSiblingRepeaterItems()
//                                     ->required()
//                                     ->live(),
//                                 TextInput::make('text')
//                                     ->label('Text')
//                                     ->visible(fn($record, $get): bool => 'PHONE_NUMBER' === $get('type')
//                                         || 'URL' === $get('type')
//                                         || 'QUICK_REPLY' === $get('type'))
//                                     ->required(),
//                             ]),

//                             Grid::make(2)->schema([
//                                 TextInput::make('url')
//                                     ->label(__('message.url'))
//                                     ->visible(fn($record, $get): bool => 'URL' === $get('type'))
//                                     ->required()
//                                     ->url(),
//                                 TextInput::make('phone_number')
//                                     ->label(__('message.phone_number'))
//                                     ->visible(fn($record, $get): bool => 'PHONE_NUMBER' === $get('type'))
//                                     ->required(),
//                             ]),
//                         ])
//                             ->visible(fn($record, $get): bool => $this->isWhatsAppYCloud())
//                             ->maxItems(10),
//                     ])
//                         ->columns(1)
//                         ->hiddenLabel()
//                         ->collapsible()
//                         ->maxItems(count(BroadcastService::EVENT_LISTENERS)),
//                 ]),

//         ])->statePath('data');
//     }

//     protected function getProviderByType($type)
//     {
//         return BroadcastService::BROADCAST_PROVIDERS[$type] ?? [];
//     }

//     protected function isWhatsAppYCloud()
//     {
//         return 'WhatsApp' === $this->data['type'] && 'YCloud' === $this->data['provider'];
//     }

//     public function updatedDataType($value)
//     {
//         // Set default provider.
//         $options = $this->getProviderByType($this->data['type']);

//         $this->data['provider'] = $options ? array_keys($options)[0] : '';

//         $this->resetAndLoadSetting();
//     }

//     public function updatedDataProvider()
//     {
//         $this->resetAndLoadSetting();
//     }

//     public function save()
//     {
//         // Get the form state.
//         $state = $this->form->getState();

//         // Update or create the provider settings.
//         $entity = BroadcastSettingModel::firstOrNew(['type' => $state['type'], 'provider' => $state['provider']]);
//         $entity->configuration = Arr::except($state, ['type', 'provider', 'is_active']);
//         $entity->is_active = $state['is_active'];

//         // Generate template if necessary.
//         // BroadcastService::provider($entity)->synchronizeTemplate();

//         if ($entity->save()) {
//             Notification::make()->success()->title('Success')->body('Broadcast setting updated')->send();
//         } else {
//             Notification::make()->danger()->title('Error')->body('Failed to update broadcast setting')->send();
//         }

//         // Reload setting.
//         $this->resetAndLoadSetting();
//     }

//     protected function getFormActions(): array
//     {
//         return [
//             Action::make('save')
//                 ->label('Save')
//                 ->submit('save'),
//         ];
//     }
// }
