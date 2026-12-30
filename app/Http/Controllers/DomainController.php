<?php

namespace App\Http\Controllers;

use App\Enums\DomainStatus;
use App\Http\Requests\SaveDomainRequest;
use App\Models\Company;
use App\Models\Domain;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DomainController extends Controller
{
    public function index(Request $request): View
    {
        $status = DomainStatus::tryFrom($this->filter($request, 'status'));
        $search = $this->filter($request, 'search');

        $domains = Domain::with('company')
            ->search($search)
            ->when($status, fn ($query) => $query->withStatus($status))
            ->orderBy('expiration_date')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('domains.index', compact('domains', 'status', 'search'));
    }

    public function create(): View
    {
        return view('domains.create', ['domain' => new Domain, 'companies' => $this->companies()]);
    }

    public function store(SaveDomainRequest $request): RedirectResponse
    {
        $domain = $request->fillDomain(new Domain);
        $domain->user()->associate($request->user());
        $domain->save();

        return to_route('domains.index')->with('success', __('Domain saved.'));
    }

    public function edit(Domain $domain): View
    {
        return view('domains.edit', ['domain' => $domain, 'companies' => $this->companies()]);
    }

    public function update(SaveDomainRequest $request, Domain $domain): RedirectResponse
    {
        $request->fillDomain($domain)->save();

        return to_route('domains.index')->with('success', __('Domain saved.'));
    }

    public function destroy(Domain $domain): RedirectResponse
    {
        $domain->delete();

        return to_route('domains.index')->with('success', __('Domain deleted.'));
    }

    /** @return array<int, string> */
    private function companies(): array
    {
        return Company::query()->orderBy('name')->pluck('name', 'id')->all();
    }
}
