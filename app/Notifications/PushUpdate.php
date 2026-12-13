<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
// Ensure this matches your version's requirements
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class PushUpdate extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via(object $notifiable): array
    {
        // This triggers both the Gmail (mail) and Firebase (FcmChannel) [cite: 188]
        return ['mail', FcmChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        return FcmMessage::create()
            ->notification(FcmNotification::create() // Use notification() instead of setNotification()
                ->title('Hotel Update!') // Use title() instead of setTitle()
                ->body('Your mobile booking has been updated.') // Use body() instead of setBody()
                ->image('https://yourdomain.com/logo.png')); // Use image() instead of setImage()
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Update - Luxury Hotel')
            ->line('Your mobile booking has been updated.')
            ->action('View Booking', url('/'))
            ->line('Thank you for choosing Luxury Hotel!');
    }
}
