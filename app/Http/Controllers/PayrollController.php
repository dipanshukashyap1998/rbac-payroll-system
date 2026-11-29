<?php

namespace App\Http\Controllers;

use App\DTO\PayrollIndexQueryData;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function __construct(private readonly PayrollService $service) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin(), 403, 'Only admin can view company payroll runs.');

        $data = PayrollIndexQueryData::fromRequest($request);
        $payrolls = $this->service->paginateForUser($data->userId);

        return view('payrolls.index', compact('payrolls'));
    }
}
