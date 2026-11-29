<?php

namespace App\Repositories;

use RuntimeException;

class HelpCenterRepository
{
    public function readGuide(string $path): string
    {
        if (! is_file($path)) {
            throw new RuntimeException('The product guide is missing.');
        }

        return (string) file_get_contents($path);
    }
}
