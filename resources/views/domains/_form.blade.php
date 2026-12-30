@if ($companies === [])
    <x-empty-state icon="building-2" :title="__('No companies yet')">
        <a class="font-medium text-brand-800 underline" href="{{ route('companies.create') }}">{{ __('Create a company before adding domains.') }}</a>
    </x-empty-state>
@else
    <form class="panel max-w-2xl space-y-5 p-4 sm:p-6" method="POST" action="{{ $domain->exists ? route('domains.update', $domain) : route('domains.store') }}">
        @csrf
        @if ($domain->exists)
            @method('PUT')
        @endif
        <x-field name="name" :label="__('Domain')" :value="$domain->name" placeholder="example.com" maxlength="253" required autocapitalize="none" spellcheck="false" autocomplete="off" />
        <div>
            <label class="label" for="company_id">{{ __('Company') }}</label>
            <select class="input" id="company_id" name="company_id" required aria-describedby="company_id-hint" @error('company_id') aria-invalid="true" @enderror>
                <option value="">{{ __('Choose a company') }}</option>
                @foreach ($companies as $id => $name)
                    <option value="{{ $id }}" @selected((int) old('company_id', $domain->company_id) === $id)>{{ $name }}</option>
                @endforeach
            </select>
            <p class="hint" id="company_id-hint">{{ __('Where the domain is registered or hosted.') }}</p>
            <x-field-error id="company_id" :message="$errors->first('company_id')" />
        </div>
        <x-field name="expiration_date" type="date" :label="__('Expiration date')" :value="$domain->expiration_date?->format('Y-m-d')" required />
        <div>
            <label class="flex min-h-11 items-center gap-2 text-sm">
                <input class="checkbox" type="checkbox" name="pending" value="1" aria-describedby="pending-hint" @checked($errors->any() ? old('pending') : $domain->isPending())> {{ __('Pending registration') }}
            </label>
            <p class="hint" id="pending-hint">{{ __('Active and expired are calculated from the expiration date.') }}</p>
        </div>
        <x-form-actions :cancel="route('domains.index')" />
    </form>
@endif
