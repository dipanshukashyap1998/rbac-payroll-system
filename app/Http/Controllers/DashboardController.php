<?php

namespace App\Http\Controllers;

use App\DTO\DashboardQueryData;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService) {}

    public function index(Request $request): View|RedirectResponse
    {
        $data = DashboardQueryData::fromRequest($request);
        if ($this->dashboardService->requiresCompanySetup($data->userId)) {
            return redirect()->route('companies.create')
                ->with('status', 'Create your company first to unlock company modules.');
        }
        $dashboard = $this->dashboardService->dashboardForUser($data->userId);

        return view('dashboard.index', [
            'visibleModules' => $dashboard['visibleModules'],
            'dashboardStats' => $dashboard['dashboardStats'],
            'userGrowth' => $dashboard['userGrowth'],
        ]);
    }
}
