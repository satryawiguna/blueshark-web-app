<?php

namespace App\Supports;

use Illuminate\Support\HtmlString;
use JsonSerializable;

class JavaScriptFunction implements JsonSerializable
{
    protected string $expression;

    public function __construct(string $expression)
    {
        $this->expression = $expression;
    }

    public static function make(string $expression): static
    {
        return new static($expression);
    }

    public function jsonSerialize(): mixed
    {
        // return raw JS instead of quoted string
        return new HtmlString($this->expression);
    }
}
