<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewFileTransferNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $senderName,
        public string $partnerName,
        public int $filesCount,
        public string $transferUrl
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        // Traduit automatiquement selon la langue (1 = fr, 2 = en) de l'admin destinataire
        $locale = ((int) ($notifiable->lang ?? 1)) === 2 ? 'en' : 'fr';

        return [
            'title' => __('nav.new_deposit_notif_title', [], $locale),
            'message' => __('nav.new_deposit_notif_message', [
                'sender' => $this->senderName,
                'partner' => $this->partnerName,
                'count' => $this->filesCount,
            ], $locale),
            'url' => $this->transferUrl,
        ];
    }
}
