<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CourrierNotification extends Notification
{
    use Queueable;

    public $courrier;
    public $messageText;

    public function __construct($courrier, $messageText)
    {
        $this->courrier = $courrier;
        $this->messageText = $messageText;
    }

    // 📩 channels (database + email)
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    // 📧 Email
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Notification Courrier')
            ->line($this->messageText)
            ->line('Numéro: ' . $this->courrier->numero_ordre)
            ->line('Merci.');
    }

    // 💾 Database notification
    public function toArray($notifiable)
    {
        return [
            'courrier_id' => $this->courrier->id,
            'message' => $this->messageText,
            'numero_ordre' => $this->courrier->numero_ordre,
        ];
    }
}