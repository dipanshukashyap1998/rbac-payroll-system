<?php

namespace App\Http\Controllers;

use App\DTO\HelpCenterQueryData;
use App\Services\HelpCenterService;
use Illuminate\View\View;

class HelpCenterController extends Controller
{
    public function __construct(private readonly HelpCenterService $service) {}

    public function index(): View
    {
        return view('help.index', $this->service->guide(HelpCenterQueryData::make()));
    }
}
