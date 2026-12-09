<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Database\ModelIdentifier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;

#[DeleteWhenMissingModels]
class NewParticipantRegistrationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly ?User $participant) {}

    protected function getRestoredPropertyValue($value)
    {
        try {
            return parent::getRestoredPropertyValue($value);
        } catch (ModelNotFoundException $exception) {
            // Existing jobs may have been queued without the discard flag.
            if ($value instanceof ModelIdentifier && $value->getClass() === User::class) {
                return null;
            }

            throw $exception;
        }
    }

    public function shouldSend(object $notifiable, string $channel): bool
    {
        return $this->participant !== null;
    }

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): ?MailMessage
    {
        if ($this->participant === null) {
            return null;
        }

        $registeredAt = $this->participant->created_at?->copy()->setTimezone(
            $notifiable->effectiveTimezone(),
        );
        $brandName = (string) config('mail.brand_name', 'LEADHub');

        return (new MailMessage)
            ->subject('New '.$brandName.' participant registration')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('A new participant has registered for '.$brandName.' and needs access review.')
            ->line('Name: '.$this->participant->name)
            ->line('Email: '.$this->participant->email)
            ->line('Registered: '.($registeredAt?->format('l, F j, Y \\a\\t g:i A') ?? 'Unknown'))
            ->action('Review registration', route('admin.members.index'))
            ->line('Review the participant against the approved participant list before granting access.')
            ->line('Times are shown in '.$notifiable->effectiveTimezoneLabel($registeredAt).'.');
    }
}
