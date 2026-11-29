<?php

namespace App\Http\Controllers;

use App\DTO\SalaryComponentStoreData;
use App\DTO\SalaryComponentUpdateData;
use App\Http\Requests\SalaryComponentStoreRequest;
use App\Http\Requests\SalaryComponentUpdateRequest;
use App\Models\SalaryComponent;
use App\Repositories\SalaryComponentRepository;
use App\Services\SalaryComponentManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SalaryComponentController extends Controller
{
    public function __construct(
        private readonly SalaryComponentRepository $repository,
        private readonly SalaryComponentManagementService $service,
    ) {}

    public function index($salaryStructureId): View
    {
        $salaryStructure = $this->service->findStructure((int) $salaryStructureId);
        $components = $this->repository->components($salaryStructure);

        return view('salary-components.index', compact('salaryStructure', 'components'));
    }

    public function create($salaryStructureId): View
    {
        $salaryStructure = $this->service->findStructure((int) $salaryStructureId);

        return view('salary-components.create', compact('salaryStructure'));
    }

    public function store(SalaryComponentStoreRequest $request, $salaryStructureId): RedirectResponse
    {
        $salaryStructure = $this->service->findStructure((int) $salaryStructureId);
        $this->service->store($salaryStructure, SalaryComponentStoreData::fromRequest($request));

        return redirect()->route('salary-structures.components.index', $salaryStructure)
            ->with('status', 'Component added successfully');
    }

    public function edit($salaryStructureId, SalaryComponent $component): View
    {
        $salaryStructure = $this->service->findStructure((int) $salaryStructureId);
        $this->service->authorizeComponent($salaryStructure, $component);

        return view('salary-components.edit', compact('salaryStructure', 'component'));
    }

    public function update(SalaryComponentUpdateRequest $request, $salaryStructureId, SalaryComponent $component): RedirectResponse
    {
        $salaryStructure = $this->service->findStructure((int) $salaryStructureId);
        $this->service->authorizeComponent($salaryStructure, $component);
        $this->service->update($component, SalaryComponentUpdateData::fromRequest($request));

        return redirect()->route('salary-structures.components.index', $salaryStructure)
            ->with('status', 'Component updated successfully');
    }

    public function destroy($salaryStructureId, SalaryComponent $component): RedirectResponse
    {
        $salaryStructure = $this->service->findStructure((int) $salaryStructureId);
        $this->service->authorizeComponent($salaryStructure, $component);
        $this->service->delete($component);

        return redirect()->route('salary-structures.components.index', $salaryStructure)
            ->with('status', 'Component deleted successfully');
    }
}
