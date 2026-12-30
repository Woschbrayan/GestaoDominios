@props(['label', 'value'])
<form class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end" method="GET">
    <div class="sm:w-80">
        <label class="label" for="search">{{ $label }}</label>
        <input class="input" id="search" name="search" type="search" maxlength="255" value="{{ $value }}">
    </div>
    {{ $slot }}
    <button class="btn btn-secondary" type="submit">{{ __('Search') }}</button>
</form>
