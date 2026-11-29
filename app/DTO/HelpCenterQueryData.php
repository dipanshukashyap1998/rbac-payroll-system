<?php

namespace App\DTO;

readonly class HelpCenterQueryData
{
    public function __construct(public string $guidePath) {}

    public static function make(): self
    {
        return new self(base_path('resources/docs/product-guide.md'));
    }
}
