@props(['status'])
<span @class([
    'inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold',
    match ($status) {
        \App\Enums\DomainStatus::Active => 'bg-emerald-100 text-emerald-900',
        \App\Enums\DomainStatus::Expiring => 'bg-amber-100 text-amber-900',
        \App\Enums\DomainStatus::Expired => 'bg-red-100 text-red-900',
        \App\Enums\DomainStatus::Pending => 'bg-stone-200 text-stone-800',
    },
])>{{ $status->label() }}</span>
