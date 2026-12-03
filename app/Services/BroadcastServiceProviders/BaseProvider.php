<?php


namespace App\Services\BroadcastServiceProviders;


use App\Models\User;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Support\Arr;
use App\Models\BroadcastSetting;
use App\Contracts\BroadcastServiceProviderContract;
use App\Models\AccessToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BaseProvider implements BroadcastServiceProviderContract
{
    /**
     * @var BroadcastSetting
     */
    protected $setting;

    protected $sender;

    protected $recipient;

    /**
     * Available templates setting.
     */
    protected $templates = [];

    /**
     * Broadcast template.
     */
    protected $template;

    protected $templateData = [];

    /**
     * $order Order 
     */
    protected $order;

    public function __construct(BroadcastSetting $setting)
    {
        $this->setting = $setting;

        foreach ($setting->configuration['templates'] ?? [] as $template) {
            $this->templates[$template['event']] = $template;
        }
    }

    /**
     * @inheritDoc
     */
    public function template($template)
    {
        $this->template = $template;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function sender($sender)
    {
        $this->sender = $sender;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function recipient($recipient)
    {
        $this->recipient = $recipient;

        return $this;
    }


    public function getMessage(array $data = [])
    {
        if (isset($this->templates[$this->template]['message'])) {
            $message = $this->templates[$this->template]['message'];

            foreach ($data as $key => $value) {
                $message = str_replace('{{' . $key . '}}', $value, $message);

                $this->templateData['{{' . $key . '}}'] = $value;
            }

            return $message;
        }

        return 'Template message not found';
    }

    /**
     * @inheritDoc
     */
    public function order(Order $order)
    {
        $this->order = $order;

        // return env('APP_URL') . '/?token=' . AccessToken::where('data->type', 'user_login')->where('data->data->user->id', $order->customer_id)->latest()->first()->token;
        $this->templateData = [
            '{{name}}' => $order->customer_name,
            '{{order_date}}' => date('d-m-Y', strtotime($order->created_at)),
            '{{total}}' => 'RM' . number_format($order->total, 2),
            '{{discount}}' => $order->discount,
            // '{{paid}}' => $order->payments?->sum('received_amount') ?? 0,
            '{{paid}}' => $order->paymentAmount(),
            '{{status}}' => $order->orderStatus,
            '{{order_number}}' => $order->order_number,
            '{{current_time}}' => date('d-m-Y H:i'),
            '{{admin_name}}' => Auth::user()?->name,
            '{{access_token_url}}' => env('APP_URL') . '/?token=' . AccessToken::where('data->type', 'user_login')->where('data->data->user->id', $order->customer_id)->latest()->first()?->token,
        ];

        if (isset($this->templates[$this->template]['message'])) {
            foreach ($this->getRecipients($order) as $phone => $data) {
                $message = $this->templates[$this->template]['message'];
                foreach ($data as $key => $value) $this->templateData[$key] = $value;

                foreach ($this->templateData as $key => $value) $message = str_replace($key, $value, $message);

                $this->recipient($phone);

                $this->broadcast($message);
            }
        }
    }

    protected function getRecipients(Order $order)
    {
        $group = $this->setting->configuration['broadcast_group'] ?? 'customer';

        if (
            'customer' === $group
            && $this->validateRecipientPhoneNumber($order->customer_phone_no, $order->id, 'Customer')
        )
            return [$order->customer_phone_no => ['{{name}}' => $order->customer_name]];

        // Get user(s) based on the role.
        try {
            $recipients = [];
            foreach (User::role($group)->select('id', 'name', 'email', 'phone_no')->get() as $user) {
                if ($this->validateRecipientPhoneNumber($user->phone_no, $order->id, 'Admin')) {
                    $recipients[$user->phone_no] = ['{{admin_name}}' => $user->name];
                }
            }
        } catch (\Exception $e) {
            info($e->getMessage());
        }


        return [];
    }

    protected function validateRecipientPhoneNumber($phone, $orderId, $recipientType)
    {
        if (preg_match('/^\+[1-9]\d{1,14}$/', $phone))
            return true;
        else
            info('Broadcast message for Order[' . $orderId . '] did not sent. '
                . $recipientType . ' phone number [' . $phone . '] not valid according to E.164.');
    }

    /**
     * @inheritDoc
     */
    public function broadcast($message)
    {
        info('==== No logic yet found on base provider broadcast! ====');
    }

    /**
     * @inheritDoc
     */
    public function getTemplateSetting($key, $default = null)
    {
        return Arr::get($this->templates, $this->template . '.' . $key, $default) ?? $default;
    }
}
