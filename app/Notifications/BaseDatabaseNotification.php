<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

abstract class BaseDatabaseNotification extends Notification
{
    use Queueable;

    /**
     * Seluruh notifikasi in-app CoLab-Edu dikirim melalui channel database.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }
}
