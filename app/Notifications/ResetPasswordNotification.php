<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;
    public $token;

    /**
     * Create a new notification instance.
     */
    public function __construct($token)
    {
        $this->token = $token;
        
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {   
         $url = config('app.frontend_url')
             . '/admin/auth/password-reset/'
             . $this->token
             . '?email=' . urlencode($notifiable->getEmailForPasswordReset());
        return (new MailMessage)
           ->subject('إعادة تعيين كلمة المرور')
            ->greeting('مرحباً ' . $notifiable->name . '،')
            ->line('لقد طلبت إعادة تعيين كلمة المرور لحسابك.')
            ->action('إعادة تعيين كلمة المرور', $url)
            ->line('إذا لم تطلب ذلك، فلا حاجة لاتخاذ أي إجراء آخر.')
            ->salutation('مع تحياتنا، فريق الدعم');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
