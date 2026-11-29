<?php

namespace App\Services;

use App\DTO\HelpCenterQueryData;
use App\Repositories\HelpCenterRepository;
use Illuminate\Support\Str;

class HelpCenterService
{
    public function __construct(private readonly HelpCenterRepository $repository) {}

    public function guide(HelpCenterQueryData $data): array
    {
        return [
            'title' => 'Support & Contact',
            'guideHtml' => Str::markdown($this->repository->readGuide($data->guidePath)),
        ];
    }
}
