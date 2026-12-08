<?php

namespace App\Notifications;

use App\Models\Volunteer;
use App\Models\VolunteerPhoto;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GalleryTagNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Volunteer $tagger,
        public VolunteerPhoto $photo,
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'gallery_tag',
            'tagger_id' => $this->tagger->id,
            'tagger_name' => $this->tagger->name,
            'tagger_initials' => $this->tagger->initials(),
            'photo_id' => $this->photo->id,
            'photo_url' => $this->photo->url(),
            'link' => route('volunteers.show', $this->tagger).'#gallery-post-'.($this->photo->gallery_post_id ?: $this->photo->id),
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
