<x-app-layout :title="__('Edit :name', ['name' => $domain->name])">
    @include('domains._form')
</x-app-layout>
