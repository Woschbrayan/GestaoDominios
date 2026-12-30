@props(['cancel'])
<div class="flex flex-wrap gap-3">
    <button class="btn btn-primary" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Save') }}</button>
    <a class="btn btn-secondary" href="{{ $cancel }}">{{ __('Cancel') }}</a>
</div>
