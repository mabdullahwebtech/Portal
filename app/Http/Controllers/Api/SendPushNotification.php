<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\ExpoPushNotifications\ExpoChannel;
use NotificationChannels\ExpoPushNotifications\ExpoMessage;

class SendPushNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [ExpoChannel::class];
    }

    /**
     * Get the expo push representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return ExpoMessage
     */
    public function toExpoPush($notifiable)
    {
        return ExpoMessage::create()
            ->title('Notification from ICTSchool')
            ->body('Hello! This is a test notification')
            ->priority('high')
            ->channelId('notifications')
            ->sound('default')
            ->badge(1);
    }
}