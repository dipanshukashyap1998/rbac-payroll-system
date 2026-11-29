<?php

namespace App\Http\Controllers;

use App\DTO\CompanyData;
use App\DTO\DeleteCompanyData;
use App\Http\Requests\DeleteCompanyRequest;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use App\Repositories\CompanyRepository;
use App\Services\CompanyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function __construct(
        private readonly CompanyRepository $companies,
        private readonly CompanyService $companyService,
    ) {}

    public function index(Request $request): View
    {
        $companies = $this->companies->paginateFor($request->user());

        return view('companies.index', compact('companies'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        $this->companyService->authorizeCreate($user);

        if ($this->companyService->hasOwnedCompany($user)) {
            return redirect()->route('companies.index')->with('status', 'Company profile already exists.');
        }

        return view('companies.create');
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $user = $request->user();
        $company = $this->companyService->create($user, CompanyData::fromStoreRequest($request));

        if (! $company) {
            return redirect()->route('companies.index')->with('status', 'Only one company is allowed per admin.');
        }

        return redirect()->route('dashboard')->with('status', 'Company created successfully. Your portal is now ready.');
    }

    public function edit(Request $request, Company $company): View
    {
        $this->companyService->authorizeCompanyAccess($request->user(), $company);

        return view('companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, Company $company): RedirectResponse
    {
        $this->companyService->update($request->user(), $company, CompanyData::fromUpdateRequest($request));

        return redirect()->route('companies.index')->with('status', 'Company updated successfully.');
    }

    public function destroy(DeleteCompanyRequest $request, Company $company): RedirectResponse
    {
        $this->companyService->delete(
            $request->user(),
            $company,
            new DeleteCompanyData(
                actorId: (int) $request->user()->id,
                companyId: (int) $company->id,
            ),
        );

        return redirect()->route('companies.index')->with('status', 'Company deleted successfully.');
    }
}
