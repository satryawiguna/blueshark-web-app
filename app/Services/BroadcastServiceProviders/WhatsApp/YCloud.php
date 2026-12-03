<?php


namespace App\Services\BroadcastServiceProviders\WhatsApp;


use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Arr;
use App\Models\BroadcastSetting;
use Illuminate\Support\Facades\Log;
use App\Contracts\BroadcastServiceProviderContract;
use App\Services\BroadcastServiceProviders\Setting;
use App\Services\BroadcastServiceProviders\BaseClientProvider;
use App\Services\BroadcastServiceProviders\WhatsApp\Templates\YCloud as Template;

class YCloud extends BaseClientProvider
{
    const BUTTON_TYPES = [

        'PHONE_NUMBER' => 'Phone Number', // Max 1 button
        'URL' => 'URL', // Max 2 button
        'QUICK_REPLY' => 'Quick Reply', // Max 10 button
        // 'OTP' => 'OTP', // Max 10???
        // 'COPY_CODE' => 'Copy Code', // Max 1 copy code
        // 'CATALOG' => 'Catalog', // Max 10???
        // 'MPM' => 'MPM', // Max 10???
        // 'FLOW' => 'Flow' // Max 10???
    ];

    /**
     * @var string
     */
    protected $businessId;

    /**
     * Allow template sync to YCloud server.
     */
    protected $sync = true;

    public function __construct(BroadcastSetting $setting)
    {
        parent::__construct($setting);

        $this->businessId = $setting->configuration['waba_id'];
        $this->apiKey = $setting->configuration['api_key'];
        $this->apiUrl = trim($setting->configuration['api_url'], '/');
        $this->sync = $setting->configuration['sync_to_ycloud'] ?? false;

        if (empty($this->apiUrl) || empty($this->businessId) || empty($this->apiKey)) {
            abort(501, 'Incorrect setting was given.');
        }

        return $this;
    }

    /**
     * @return BroadcastServiceProviderContract|BaseClientProvider|void
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function synchronizeTemplate()
    {
        $settings = [];

        foreach ($this->templates as $options) {
            $this->syncWithYCloud($this->setTemplateOptions($options), $options, $error);

            $settings[] = $options;
        }

        // Update BroadcastSetting entity "configuration" field.
        $this->updateBroadcastSetting($settings);

        // Sync with tenant.
        return parent::synchronizeTemplate();
    }

    /**
     * Synchronize with YCloud.
     *
     * @param array $config
     * @param array $option
     * @param null|string $error
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    protected function syncWithYCloud(array $config, array &$option, &$error = null)
    {
        // Template configuration.
        $template = Template::fromArray($config)->toArray();

        if ($this->sync) {
            try {
                if (!$this->isExistingTemplate($template['name'])) {
                    $option['last_update'] = null;

                    $this->post('whatsapp/templates', [
                        'body' => json_encode($template),
                    ]);
                } else {
                    // YCloud only allow to edit WA template once in a day.
                    if (empty($config['last_update']) || time() > strtotime('+1 day', $config['last_update'])) {
                        $option['last_update'] = time();

                        $this->patch('whatsapp/templates/' . $this->businessId . '/' . $config['template'] . '/' . $template['language'], [
                            'body' => json_encode(['components' => $template['components']]),
                        ]);
                    }
                }
            } catch (\Exception $e) {
                // Something is wrong.
                Log::error($e->getMessage());
            }
        }

        return $template;
    }

    /**
     * Check if the given template already existing on YCloud or not.
     *
     * @param $name
     * @return bool
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    protected function isExistingTemplate($name)
    {
        static $templates = [];

        if ([] === $templates) {
            $list = $this->get('whatsapp/templates', [
                'page' => 1,
                'limit' => 100,
                'includeTotal' => false,
                'filter.wabaId' => $this->businessId,
                'filter.language=en_US' => 'en_US',
            ]);

            if (isset($list->items)) {
                foreach ($list->items as $item) {
                    $templates[$item->name] = $item;
                }
            }
        }

        return isset($templates[$name]);
    }

    protected function setTemplateOptions(array $options)
    {
        $initial = [
            'template' => $this->generateEventTemplateName($options['event']),
            'businessId' => $this->businessId,
            'category' => 'UTILITY',
        ];

        if (isset($options['header_image'])) $initial['header_image'] = asset($options['header_image']);

        return $initial + $options;
    }

    /**
     * Generate template name by event.
     *
     * @param $event
     * @return string
     */
    protected function generateEventTemplateName($event)
    {
        return 'wa_template_' . $event;
    }

    protected function updateBroadcastSetting(array $templates)
    {
        BroadcastSetting::where('type', 'WhatsApp')->update([
            'configuration' => [
                'api_url' => $this->apiUrl,
                'api_key' => $this->apiKey,
                'waba_id' => $this->businessId,
                'templates' => $templates,
                'is_active' => $this->setting->is_active,
            ],
        ]);
    }

    /**
     * @inheritDoc
     */
    public function broadcast($message)
    {
        $sender = config('broadcasting.whatsapp_ycloud_sender_no');
        $options = $this->templates[$this->template];

        Log::info('==== WA Template ====');
        Log::info($this->setTemplateOptions($options));
        $template = Template::fromArray($this->setTemplateOptions($options))
            ->sendingPreparation($sender, $this->recipient, $this->templateData);

        Log::info('==== WhatsApp API CALL ====');
        $log = 'WhatsApp message send to: ' . $this->recipient . ', template: ' . $template->toArray()['template']['name'];
        if ($this->order) $log .= ', order id: ' . $this->order->id;
        Log::info($log);

        Log::info('==== Payload: ====');
        Log::info($template->toArray());



        return $this->post('whatsapp/messages/sendDirectly', ['body' => $template->toJson()]);
    }
}
