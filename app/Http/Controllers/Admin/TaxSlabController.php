<?php

namespace App\Http\Controllers\Admin;

use App\DTO\TaxSlabData;
use App\Http\Controllers\Controller;
use App\Http\Requests\TaxSlabRequest;
use App\Services\TaxConfigurationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaxSlabController extends Controller
{
    public function __construct(private readonly TaxConfigurationService $service) {}

    public function index(): View
    {
        return view('admin.tax_slabs.index', ['taxSlabs' => $this->service->taxSlabs()]);
    }

    public function create(): View
    {
        return view('admin.tax_slabs.create');
    }

    public function store(TaxSlabRequest $request): RedirectResponse
    {
        $this->service->createTaxSlab(TaxSlabData::fromRequest($request));

        return back();
    }

    public function show(int $taxSlab): View
    {
        return view('admin.tax_slabs.show', ['taxSlab' => $this->service->findTaxSlab($taxSlab)]);
    }

    public function edit(int $taxSlab): View
    {
        return view('admin.tax_slabs.edit', ['taxSlab' => $this->service->findTaxSlab($taxSlab)]);
    }

    public function update(TaxSlabRequest $request, int $taxSlab): RedirectResponse
    {
        $this->service->updateTaxSlab($taxSlab, TaxSlabData::fromRequest($request));

        return back();
    }

    public function destroy(int $taxSlab): RedirectResponse
    {
        $this->service->deleteTaxSlab($taxSlab);

        return back();
    }
}
