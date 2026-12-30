<form class="panel max-w-2xl space-y-5 p-4 sm:p-6" method="POST" action="{{ $company->exists ? route('companies.update', $company) : route('companies.store') }}">
    @csrf
    @if ($company->exists)
        @method('PUT')
    @endif
    <x-field name="name" :label="__('Name')" :value="$company->name" maxlength="255" required autocomplete="off" />
    <x-field name="website" type="url" :label="__('Website (optional)')" :value="$company->website" placeholder="https://example.com" maxlength="255" autocomplete="off" />
    <x-form-actions :cancel="route('companies.index')" />
</form>
