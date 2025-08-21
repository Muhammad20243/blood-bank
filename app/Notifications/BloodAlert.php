<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BloodAlert extends Notification
{
    use Queueable;

    private $donationRequestId;
    private $hospitalName;

    public function __construct($donationRequestId, $hospitalName)
    {
        $this->donationRequestId = $donationRequestId;
        $this->hospitalName = $hospitalName;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // أضف mail هنا
    }
    public function toMail(object $notifiable): MailMessage
    {
      return (new MailMessage)
        ->subject('🚨 طلب عاجل للتبرع بالدم')
        ->markdown('emails.welcome', [
            'hospitalName' => $this->hospitalName,
            'donationRequestId' => $this->donationRequestId,
        ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'donationRequest_id' => $this->donationRequestId,
            'name_hospital' => $this->hospitalName
        ];
    }
}
