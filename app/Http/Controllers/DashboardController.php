<?php

namespace App\Http\Controllers;

use App\Enums\DomainStatus;
use App\Models\Domain;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'counts' => collect(DomainStatus::cases())
                ->mapWithKeys(fn (DomainStatus $status) => [$status->value => Domain::withStatus($status)->count()]),
            'expiring' => Domain::with('company')
                ->withStatus(DomainStatus::Expiring)
                ->orderBy('expiration_date')
                ->limit(10)
                ->get(),
        ]);
    }
}
