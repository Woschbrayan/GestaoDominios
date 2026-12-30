<?php

namespace App\Notifications;

use App\Models\Domain;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class DomainsExpiring extends Notification
{
    /** @param Collection<int, Domain> $domains */
    public function __construct(public readonly Collection $domains) {}

    /** @return list<string> */
    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(): MailMessage
    {
        $message = (new MailMessage)
            ->subject(__('Domains to renew: :count', ['count' => $this->domains->count()]))
            ->line(__('These domains need your attention:'));

        foreach ($this->domains as $domain) {
            $message->line(__(':name (:company) expires on :date.', [
                'name' => $domain->name,
                'company' => $domain->company->name,
                'date' => $domain->expiration_date->isoFormat('L'),
            ]));
        }

        return $message->action(__('See domains'), route('domains.index', ['status' => 'expiring']));
    }
}
