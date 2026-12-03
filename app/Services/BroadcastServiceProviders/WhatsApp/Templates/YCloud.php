<?php


namespace App\Services\BroadcastServiceProviders\WhatsApp\Templates;


use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class YCloud
{
    protected $serial = [
        'category' => null,
        'wabaId' => null,
        'language' => null,
        'components' => [],
        'messageSendTtlSeconds' => 600,
    ];

    protected $data = [];

    protected $body = [];

    protected $header = [];

    protected $footer = [];

    protected $buttons = [];

    protected $formatter = 0;

    public function __construct($category, $businessId, $template, $language = 'en_US')
    {
        $this->serial['name'] = Str::snake($template);
        $this->serial['wabaId'] = $businessId;
        $this->serial['category'] = $category;
        $this->serial['language'] = $language;
    }

    /**
     * @param array $config [
     *
     * ============
     * Required
     * ============
     *
     * string category,
     * string template (snake case),
     * string businessId,
     * string message
     *
     * ============
     * Optional
     * ============
     * string header_text|string header_image|string header_video|string header_document
     * string footer
     * array buttons
     * ]
     *
     * @return static
     */
    public static function fromArray(array $config)
    {
        $template = new static($config['category'], $config['businessId'], $config['template']);
        $template->setBody($config['message']);

        if (isset($config['header_text']) && is_string($config['header_text'])) $template->setHeader($config['header_text']);

        if (isset($config['header_image']) && is_string($config['header_image'])) $template->setHeaderImage($config['header_image']);

        if (isset($config['header_video']) && is_string($config['header_video'])) $template->setHeaderVideo($config['header_video']);

        if (isset($config['header_document']) && is_string($config['header_document'])) $template->setHeaderDocument($config['header_document']);

        if (isset($config['footer']) && is_string($config['footer'])) $template->setFooter($config['footer']);


        foreach ($config['buttons'] as $button) {
            switch ($button['type']) {
                case 'PHONE_NUMBER':
                    $template->setPhone($button['text'], $button['phone_number']);
                    break;
                case 'URL':
                    $template->setButtonUrl($button['text'], $button['url']);
                    break;
                case 'QUICK_REPLY':
                    $template->setButtonQuickReply($button['text']);
                    break;
            }
        }

        return $template;
    }

    public function setBody($text, array $defaults = [])
    {
        if ([] === $defaults) {
            preg_match_all('/{{+(.*?)}}/', $text, $defaults);

            // Trim white space.
            $defaults = array_map('trim', $defaults[1]);
        }

        $this->body = [
            'type' => 'BODY',
            'text' => $text,
            'example' => ['body_text' => [$defaults]],
        ];
    }

    public function setHeader($text)
    {
        $this->header = [
            'type' => 'HEADER',
            'format' => 'text',
            'text' => $text,
            'example' => [
                'header_text' => [$text],
            ],
        ];
    }

    public function setHeaderImage($url)
    {
        if ('local' === config('app.env')) {
            $url = 'https://oss-ycloud-publicread.oss-ap-southeast-1.aliyuncs.com/online/BASE-FILE/2024/09/20/eb31df47-b8a0-4f09-84c6-eeaa468aee3b.jpg';
        }

        return $this->setHeaderFile($url, 'IMAGE');
    }

    public function setHeaderFile($url, $format)
    {
        if (in_array($format, ['IMAGE', 'VIDEO', 'DOCUMENT'])) {
            $this->header = [
                'type' => 'HEADER',
                'format' => $format,
                'example' => [
                    'header_url' => [$url],
                ],
            ];
        }

        return $this;
    }

    public function setHeaderVideo($url)
    {
        return $this->setHeaderFile($url, 'VIDEO');
    }

    public function setHeaderDocument($url)
    {
        return $this->setHeaderFile($url, 'DOCUMENT');
    }

    public function setFooter($text)
    {
        $this->footer = ['type' => 'FOOTER', 'text' => $text];

        return $this;
    }

    public function setPhone($text, $number)
    {
        $this->buttons[] = [
            'type' => 'PHONE_NUMBER',
            'text' => $text,
            'phone_number' => $number,
        ];
    }

    public function setButtonUrl($text, $url)
    {
        $this->buttons[] = [
            'type' => 'URL',
            'text' => $text,
            'url' => $url,
        ];
    }

    public function setButtonQuickReply($text)
    {
        $this->buttons[] = [
            'type' => 'URL',
            'text' => $text,
        ];
    }

    public function toJson($option = 0)
    {
        return json_encode($this->toArray(), $option);
    }

    public function toArray()
    {
        $this->compile();

        return $this->data;
    }

    protected function compile()
    {
        $this->data = $this->serial;

        $this->compileBody();
        $this->compileHeader();
        $this->compileFooter();
        $this->compileButtons();

        if (1 === $this->formatter) {
            $serial = Arr::only($this->data, ['from', 'to', 'type']);

            $serial['template'] = [
                'name' => $this->data['name'],
                'language' => ['code' => $this->data['language'], 'policy' => 'deterministic'],
                'components' => $this->data['components'],
            ];

            $this->data = $serial;
        }

        return $this;
    }

    protected function compileBody()
    {
        switch ($this->formatter) {
            case 1:
                $body = ['type' => 'body'];

                if (isset($this->serial['data'])) {
                    foreach ($this->body['example']['body_text'][0] as $key) {
                        if (isset($this->serial['data']['{{' . $key . '}}'])) {
                            $body['parameters'][] = ['type' => 'text', 'text' => $this->serial['data']['{{' . $key . '}}']] ?? '';
                        }
                    }
                }

                $this->data['components'][] = $body;
                break;
            case 0:
                $this->data['components'][] = $this->body;
                break;
        }
    }

    protected function compileHeader()
    {
        if ([] !== $this->header) {
            switch ($this->formatter) {
                case 1:
                    $this->data['components'][] = [
                        'type' => 'header',
                        'parameters' => [[
                            'type' => strtolower($this->header['format']),
                            'image' => [
                                'link' => $this->header['example']['header_url'][0],
                            ],
                        ]],
                    ];
                    break;
                case 0:
                    $this->data['components'][] = $this->header;
                    break;
            }
        }
    }

    protected function compileFooter()
    {
        if ([] !== $this->footer) {
            switch ($this->formatter) {
                case 1:
                    break;
                case 0:
                    $this->data['components'][] = $this->footer;
                    break;
            }
        }
    }

    protected function compileButtons()
    {
        if ([] !== $this->buttons) {
            switch ($this->formatter) {
                case 1:
                    break;
                case 0:
                    $component = ['type' => 'BUTTONS'];
                    foreach ($this->buttons as $button) $component['buttons'][] = $button;
                    $this->data['components'][] = $component;
                    break;
            }
        }
    }

    public function setTtlSeconds($ttl)
    {
        $this->body['messageSendTtlSeconds'] = $ttl;

        return $this;
    }

    /**
     * Mark the template for sending message purpose.
     *
     * @param $sender
     * @param $receiver
     * @param array $data
     * @return $this
     */
    public function sendingPreparation($sender, $receiver, array $data = [])
    {
        $this->formatter = 1;

        $this->serial += [
            'from' => $sender,
            'to' => $receiver,
            'type' => 'template',
            'data' => $data,
        ];

        return $this;
    }
}
