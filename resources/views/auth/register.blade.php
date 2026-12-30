<x-guest-layout :title="__('Create account')">
    <form class="space-y-5" method="POST" action="{{ route('register') }}">
        @csrf
        <x-field name="name" :label="__('Name')" required autofocus autocomplete="name" />
        <x-field name="email" type="email" :label="__('Email')" required autocomplete="username" />
        <x-field name="password" type="password" :label="__('Password')" required autocomplete="new-password" />
        <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required autocomplete="new-password" />
        <button class="btn btn-primary w-full" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Create account') }}</button>
    </form>
    <p class="mt-6 text-sm"><a class="font-medium text-brand-800 underline" href="{{ route('login') }}">{{ __('Back to sign in') }}</a></p>
</x-guest-layout>
