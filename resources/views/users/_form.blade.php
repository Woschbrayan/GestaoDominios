<form class="panel max-w-2xl space-y-5 p-4 sm:p-6" method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
    @csrf
    @if ($user->exists)
        @method('PUT')
    @endif
    <x-field name="name" :label="__('Name')" :value="$user->name" required autocomplete="off" />
    <x-field name="email" type="email" :label="__('Email')" :value="$user->email" required autocomplete="off" />
    <x-field name="password" type="password" :label="__('Password')" :hint="$user->exists ? __('Leave blank to keep the current password.') : null" :required="! $user->exists" autocomplete="new-password" />
    <x-field name="password_confirmation" type="password" :label="__('Confirm password')" :required="! $user->exists" autocomplete="new-password" />
    <div>
        <label class="flex min-h-11 items-center gap-2 text-sm">
            <input class="checkbox" type="checkbox" name="is_admin" value="1" aria-describedby="is_admin-hint" @checked($errors->any() ? old('is_admin') : $user->is_admin)> {{ __('Administrator') }}
        </label>
        <p class="hint" id="is_admin-hint">{{ __('Administrators also manage users and receive the expiration emails.') }}</p>
        <x-field-error id="is_admin" :message="$errors->first('is_admin')" />
    </div>
    <x-form-actions :cancel="route('users.index')" />
</form>
