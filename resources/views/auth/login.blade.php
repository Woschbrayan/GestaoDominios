<x-guest-layout :title="__('Sign in')">
    <form class="space-y-5" method="POST" action="{{ route('login') }}">
        @csrf
        <x-field name="email" type="email" :label="__('Email')" required autofocus autocomplete="username" />
        <x-field name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
        <label class="flex min-h-11 items-center gap-2 text-sm">
            <input class="checkbox" type="checkbox" name="remember"> {{ __('Remember me') }}
        </label>
        <button class="btn btn-primary w-full" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Sign in') }}</button>
    </form>
    @if (config('domains.allow_registration'))
        <p class="mt-6 text-sm">{{ __('No account yet?') }} <a class="font-medium text-brand-800 underline" href="{{ route('register') }}">{{ __('Create account') }}</a></p>
    @endif
</x-guest-layout>
