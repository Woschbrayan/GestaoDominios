<?php

namespace App\Models;

use App\Enums\DomainStatus;
use Database\Factories\DomainFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Domain extends Model
{
    /** @use HasFactory<DomainFactory> */
    use HasFactory;

    protected $fillable = ['company_id', 'name', 'expiration_date'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['expiration_date' => 'date'];
    }

    protected static function booted(): void
    {
        static::saving(function (Domain $domain) {
            $domain->status = $domain->currentStatus()->databaseValue();
        });
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Company, $this> */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * The date decides, because the stored status gets old by itself. Only
     * "pending" is information that the date does not have.
     */
    public function currentStatus(): DomainStatus
    {
        return match (true) {
            $this->expiration_date->isBefore(today()) => DomainStatus::Expired,
            $this->isPending() => DomainStatus::Pending,
            $this->expiration_date->lte(self::expiringLimit()) => DomainStatus::Expiring,
            default => DomainStatus::Active,
        };
    }

    public function isPending(): bool
    {
        return $this->status === DomainStatus::Pending->databaseValue();
    }

    public function daysLeft(): int
    {
        return (int) today()->diffInDays($this->expiration_date);
    }

    /** @param Builder<Domain> $query */
    public function scopeWithStatus(Builder $query, DomainStatus $status): void
    {
        $pending = DomainStatus::Pending->databaseValue();

        if ($status === DomainStatus::Expired) {
            $query->whereDate('expiration_date', '<', today());

            return;
        }

        $query->whereDate('expiration_date', '>=', today())
            ->where('status', $status === DomainStatus::Pending ? '=' : '!=', $pending);

        if ($status === DomainStatus::Expiring) {
            $query->whereDate('expiration_date', '<=', self::expiringLimit());
        }
    }

    /** @param Builder<Domain> $query */
    public function scopeSearch(Builder $query, ?string $search): void
    {
        $query->when($search, fn (Builder $query) => $query->where(fn (Builder $query) => $query
            ->whereLike('name', "%{$search}%")
            ->orWhereHas('company', fn (Builder $query) => $query->whereLike('name', "%{$search}%"))));
    }

    private static function expiringLimit(): Carbon
    {
        return today()->addDays(config('domains.expiring_within_days'));
    }
}
