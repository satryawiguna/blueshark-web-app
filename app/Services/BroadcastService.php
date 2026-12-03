<?php


namespace App\Services;


use App\Contracts\BroadcastServiceProviderContract;
use App\Models\BroadcastSetting;
use App\Models\Order;
use App\Services\BroadcastServiceProviders\Setting;

class BroadcastService
{
    const BROADCAST_PROVIDERS = [
        'Sms' => [
            'Celcom' => 'Celcom',
            'FM' => 'FM',
            'ISms' => 'iSMS',
        ],
        'WhatsApp' => [
            'YCloud' => 'YCloud',
        ],
        'Chat' => [
            'Native' => 'Native',
        ],
    ];

    const EVENT_LISTENERS = [
        'promo_solo_upload_marii_cas' => 'Promo Solo Upload Marii Cas',
        'promo_solo_approve_marii_cas' => 'Promo Solo Approve Marii Cas',
        'promo_solo_send_counter_offer' => 'Promo Solo Send Counter Offer',
        'promo_solo_complete_order' => 'Promo Solo Complete Order',
    ];

    /**
     * Broadcast by priority.
     *
     * @param Order $order
     * @param $template
     * @return void
     */
    public static function broadcast(Order $order, $template)
    {
        $settings = BroadcastSetting::where('is_active', 1)->get()->keyBy('type');

        //FCM.
        $fcm = isset($settings['Fcm']);
        if ($fcm) {
            self::provider($settings['Fcm'])->template($template)->order($order);
            unset($settings['Fcm']);
        }

        //WhatsApp (Send only when FCM not broadcasted).
        if (!$fcm && isset($settings['WhatsApp'])) {
            self::provider($settings['WhatsApp'])->template($template)->order($order);
            unset($settings['WhatsApp']);
        }

        foreach ($settings as $setting) {
            self::provider($setting)->template($template)->order($order);
        }
    }

    /**
     * Resolve the broadcast service provider class.
     *
     * @param BroadcastSetting $setting
     * @return BroadcastServiceProviderContract
     */
    public static function provider(BroadcastSetting $setting)
    {
        $classname = 'App\Services\BroadcastServiceProviders\\' . $setting->type . '\\' . $setting->provider;

        if (!class_exists($classname)) {
            if (!class_exists($classname)) {
                $classname = 'App\Services\BroadcastServiceProviders\BaseProvider';
            }
        }

        return self::resolve(new $classname($setting));
    }

    /**
     * Resolve the broadcast service provider class.
     *
     * @param BroadcastServiceProviderContract $provider
     * @param Setting $setting
     * @return BroadcastServiceProviderContract
     */
    protected static function resolve(BroadcastServiceProviderContract $provider)
    {
        return $provider;
    }
}
