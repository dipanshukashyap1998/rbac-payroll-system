<?php

namespace App\Http\Controllers\Admin;

use App\DTO\ProfessionalTaxData;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProfessionalTaxRequest;
use App\Services\TaxConfigurationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfessionalTaxController extends Controller
{
    public function __construct(private readonly TaxConfigurationService $service) {}

    public function index(): View
    {
        return view('admin.professional_taxes.index', ['professionalTaxes' => $this->service->professionalTaxes()]);
    }

    public function create(): View
    {
        return view('admin.professional_taxes.create');
    }

    public function store(ProfessionalTaxRequest $request): RedirectResponse
    {
        $this->service->createProfessionalTax(ProfessionalTaxData::fromRequest($request));

        return back();
    }

    public function show(int $professionalTax): View
    {
        return view('admin.professional_taxes.show', ['professionalTax' => $this->service->findProfessionalTax($professionalTax)]);
    }

    public function edit(int $professionalTax): View
    {
        return view('admin.professional_taxes.edit', ['professionalTax' => $this->service->findProfessionalTax($professionalTax)]);
    }

    public function update(ProfessionalTaxRequest $request, int $professionalTax): RedirectResponse
    {
        $this->service->updateProfessionalTax($professionalTax, ProfessionalTaxData::fromRequest($request));

        return back();
    }

    public function destroy(int $professionalTax): RedirectResponse
    {
        $this->service->deleteProfessionalTax($professionalTax);

        return back();
    }
}
