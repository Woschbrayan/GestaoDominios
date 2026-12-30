<x-app-layout :title="__('Edit :name', ['name' => $company->name])">
    @include('companies._form')
</x-app-layout>
