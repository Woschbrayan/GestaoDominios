<x-app-layout :title="__('Users')">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('users.create') }}"><x-icon name="plus" /> {{ __('New user') }}</a>
    </x-slot:actions>

    <x-search :label="__('Name or email')" :value="$search" />

    <div class="panel">
        @forelse ($users as $user)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 px-4 py-4 last:border-0 sm:px-6">
                <div class="min-w-0">
                    <p class="break-words font-semibold">{{ $user->name }}</p>
                    <p class="break-all text-sm text-stone-600">{{ $user->email }} · {{ $user->is_admin ? __('Administrator') : __('Operator') }}</p>
                </div>
                <div class="flex gap-2">
                    <a class="btn btn-secondary" href="{{ route('users.edit', $user) }}" aria-label="{{ __('Edit :name', ['name' => $user->name]) }}">{{ __('Edit') }}</a>
                    @unless ($user->is(auth()->user()))
                        <x-confirm-dialog id="delete-{{ $user->id }}" :action="route('users.destroy', $user)" method="DELETE" :trigger="__('Delete')" :confirm="__('Delete')" :title="__('Delete :name?', ['name' => $user->name])">
                            {{ __('The domains added by this user are kept.') }}
                        </x-confirm-dialog>
                    @endunless
                </div>
            </div>
        @empty
            <x-empty-state icon="users-round" :title="__('No users found')">{{ __('Try another search.') }}</x-empty-state>
        @endforelse
        <x-pagination :items="$users" />
    </div>
</x-app-layout>
