<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        return view('companies.index', [
            'companies' => Company::withCount('domains')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('companies.create', ['company' => new Company]);
    }

    public function store(SaveCompanyRequest $request): RedirectResponse
    {
        Company::create($request->validated());

        return to_route('companies.index')->with('success', __('Company saved.'));
    }

    public function edit(Company $company): View
    {
        return view('companies.edit', ['company' => $company]);
    }

    public function update(SaveCompanyRequest $request, Company $company): RedirectResponse
    {
        $company->update($request->validated());

        return to_route('companies.index')->with('success', __('Company saved.'));
    }

    public function destroy(Company $company): RedirectResponse
    {
        if ($company->domains()->exists()) {
            return to_route('companies.index')->with('error', __('This company has domains. Move or delete them first.'));
        }

        $company->delete();

        return to_route('companies.index')->with('success', __('Company deleted.'));
    }
}
