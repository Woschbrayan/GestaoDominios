<x-app-layout :title="__('Overview')">
    <dl class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach (\App\Enums\DomainStatus::cases() as $status)
            <div class="panel p-4 sm:p-6">
                <dt class="text-sm text-stone-600">{{ $status->label() }}</dt>
                <dd class="mt-1 text-3xl font-bold">
                    <a class="hover:underline" href="{{ route('domains.index', ['status' => $status->value]) }}">{{ $counts[$status->value] }}</a>
                </dd>
            </div>
        @endforeach
    </dl>

    <h2 class="mb-3 text-lg font-semibold">{{ __('Next to expire') }}</h2>
    <div class="panel">
        @forelse ($expiring as $domain)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 px-4 py-3 last:border-0 sm:px-6">
                <div class="min-w-0">
                    <a class="break-all font-semibold text-brand-800 underline" href="{{ route('domains.edit', $domain) }}">{{ $domain->name }}</a>
                    <p class="text-sm text-stone-600">{{ $domain->company->name }}</p>
                </div>
                <p class="text-sm">
                    {{ $domain->expiration_date->isoFormat('L') }} ·
                    <strong>{{ $domain->daysLeft() === 0 ? __('today') : trans_choice(':count day|:count days', $domain->daysLeft()) }}</strong>
                </p>
            </div>
        @empty
            <x-empty-state icon="circle-check" :title="__('Nothing to renew')">
                {{ __('No domain expires in the next :days days.', ['days' => config('domains.expiring_within_days')]) }}
            </x-empty-state>
        @endforelse
    </div>
    <p class="mt-3 text-sm text-stone-600">{{ __('Active includes the domains that expire soon.') }}</p>
</x-app-layout>
