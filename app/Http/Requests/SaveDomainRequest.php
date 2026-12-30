<?php

namespace App\Http\Requests;

use App\Enums\DomainStatus;
use App\Models\Domain;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveDomainRequest extends FormRequest
{
    private const PATTERN = '/^(?!-)[\p{L}\p{N}-]{1,63}(?<!-)(\.(?!-)[\p{L}\p{N}-]{1,63}(?<!-))+$/u';

    /** Accepts pasted addresses such as "https://Example.com/". */
    protected function prepareForValidation(): void
    {
        if (! is_string($this->input('name'))) {
            return;
        }

        $name = mb_strtolower(trim($this->input('name')));
        $name = preg_replace('#^https?://#', '', $name);

        $this->merge(['name' => preg_replace('#[/?\#].*$#', '', $name)]);
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:253', 'regex:'.self::PATTERN, Rule::unique(Domain::class)->ignore($this->route('domain'))],
            'company_id' => ['required', 'integer', 'exists:companies,id'],
            'expiration_date' => ['required', 'date_format:Y-m-d', 'after:1980-01-01', 'before:2200-01-01'],
            'pending' => ['nullable', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.regex' => __('Enter a valid domain, such as example.com.'),
            'name.unique' => __('This domain is already registered.'),
        ];
    }

    public function fillDomain(Domain $domain): Domain
    {
        $domain->fill($this->safe(['name', 'company_id', 'expiration_date']));
        $domain->status = $this->boolean('pending') ? DomainStatus::Pending->databaseValue() : null;

        return $domain;
    }
}
