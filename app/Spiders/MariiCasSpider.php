<?php

namespace App\Spiders;

use Generator;
use RoachPHP\Downloader\Middleware\RequestDeduplicationMiddleware;
use RoachPHP\Extensions\LoggerExtension;
use RoachPHP\Extensions\StatsCollectorExtension;
use RoachPHP\Http\Response;
use RoachPHP\Spider\BasicSpider;
use RoachPHP\Spider\ParseResult;

class MariiCasSpider extends BasicSpider
{
    public array $startUrls = [];


    /**
     * @return Generator<ParseResult>
     */
    public function parse(Response $response): Generator
    {
        $customer = $response
            ->filter('.form-control')->each(function ($node) {
                return $node->attr('value');
            });

        $code = $response->filter('strong')->text();

        // dd([$customer, $code]);
        yield $this->item(['customer' => $customer, 'code' => $code]);
    }
}
