<?php


namespace App\Contracts;

use App\Models\Order;
use App\Services\BroadcastServiceProviders\Setting;

interface BroadcastServiceProviderContract
{

    /**
     * Set the template name.
     * 
     * @param string $template
     * @return static
     */

    public function template($template);

    /**
     * Set the sender no.
     * 
     * @param string $sender
     * @return static
     */
    public function sender($sender);

    /**
     * Set the recipient no.
     * 
     * @param string $recipient
     * @return static
     */
    public function recipient($recipient);

    /**
     * Broadcast the message, using order as reference.
     *
     * @param Order $order The reference order.
     * @return mixed
     */
    public function order(Order $order);

    /**
     * Broadcast the message.
     *
     * @param string $message The message string.
     * @param array $files
     * @return mixed
     */
    public function broadcast($message);

    /**
     * Get broadcast setting value.
     * 
     * @param $key
     * @param $default
     * @return mixed
     */
    public function getTemplateSetting($key, $default = null);
}
