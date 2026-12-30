<x-app-layout :title="__('Domains')">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('domains.create') }}"><x-icon name="plus" /> {{ __('New domain') }}</a>
    </x-slot:actions>

    <x-search :label="__('Domain or company')" :value="$search">
        <div class="sm:w-52">
            <label class="label" for="status">{{ __('Status') }}</label>
            <select class="input" id="status" name="status">
                <option value="">{{ __('All') }}</option>
                @foreach (\App\Enums\DomainStatus::cases() as $option)
                    <option value="{{ $option->value }}" @selected($option === $status)>{{ $option->label() }}</option>
                @endforeach
            </select>
        </div>
    </x-search>

    <div class="panel">
        @forelse ($domains as $domain)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 px-4 py-4 last:border-0 sm:px-6">
                <div class="min-w-0 flex-1 basis-60">
                    <p class="break-all font-semibold">{{ $domain->name }}</p>
                    <p class="text-sm text-stone-600">{{ $domain->company->name }} · {{ __('expires on :date', ['date' => $domain->expiration_date->isoFormat('L')]) }}</p>
                </div>
                <x-status-badge :status="$domain->currentStatus()" />
                <div class="flex gap-2">
                    <a class="btn btn-secondary" href="{{ route('domains.edit', $domain) }}" aria-label="{{ __('Edit :name', ['name' => $domain->name]) }}">{{ __('Edit') }}</a>
                    <x-confirm-dialog id="delete-{{ $domain->id }}" :action="route('domains.destroy', $domain)" method="DELETE" :trigger="__('Delete')" :confirm="__('Delete')" :title="__('Delete :name?', ['name' => $domain->name])">
                        {{ __('This cannot be undone.') }}
                    </x-confirm-dialog>
                </div>
            </div>
        @empty
            <x-empty-state icon="globe" :title="__('No domains found')">
                {{ $search || $status ? __('Try another search or status.') : __('Add the first one with the button above.') }}
            </x-empty-state>
        @endforelse
        <x-pagination :items="$domains" />
    </div>
</x-app-layout>
