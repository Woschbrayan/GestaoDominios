<x-app-layout :title="__('Companies')">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('companies.create') }}"><x-icon name="plus" /> {{ __('New company') }}</a>
    </x-slot:actions>

    <div class="panel">
        @forelse ($companies as $company)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 px-4 py-4 last:border-0 sm:px-6">
                <div class="min-w-0">
                    <p class="break-words font-semibold">{{ $company->name }}</p>
                    <p class="break-all text-sm text-stone-600">
                        {{ trans_choice(':count domain|:count domains', $company->domains_count) }}
                        @if ($company->website && preg_match('#^https?://#i', $company->website))
                            · <a class="underline" href="{{ $company->website }}" target="_blank" rel="noopener noreferrer">{{ $company->website }}</a>
                        @endif
                    </p>
                </div>
                <div class="flex gap-2">
                    <a class="btn btn-secondary" href="{{ route('companies.edit', $company) }}" aria-label="{{ __('Edit :name', ['name' => $company->name]) }}">{{ __('Edit') }}</a>
                    @if ($company->domains_count === 0)
                        <x-confirm-dialog id="delete-{{ $company->id }}" :action="route('companies.destroy', $company)" method="DELETE" :trigger="__('Delete')" :confirm="__('Delete')" :title="__('Delete :name?', ['name' => $company->name])">
                            {{ __('This cannot be undone.') }}
                        </x-confirm-dialog>
                    @endif
                </div>
            </div>
        @empty
            <x-empty-state icon="building-2" :title="__('No companies yet')">{{ __('Add the first one with the button above.') }}</x-empty-state>
        @endforelse
        <x-pagination :items="$companies" />
    </div>
</x-app-layout>
