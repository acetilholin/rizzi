<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class Message extends Notification
{
    use Queueable;

    public $emailSender, $fullname, $message, $country, $city;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($emailSender, $fullname, $message, $country, $city)
    {
        $this->emailSender = $emailSender;
        $this->fullname = $fullname;
        $this->message = $message;
        $this->country = $country;
        $this->city = $city;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $timestamp = date('H:i d-m-Y');
        return (new MailMessage)
            ->from(env('MAIL_FROM_ADDRESS'))
            ->replyTo($this->emailSender, $this->fullname)
            ->cc(env('MAIL_CC_INQUIRY', 'kosmina.gregor@gmail.com'))
            ->subject(trans('messages.newMessage'))
            ->line(trans('messages.newMessageTitle'))
            ->line($this->detailsTable($timestamp))
            ->line($this->messageBox());
    }

    private function detailsTable($timestamp)
    {
        $email = e($this->emailSender);
        $rows = [
            [trans('messages.email'), '<a href="mailto:'.$email.'" style="color:#800000;text-decoration:none;">'.$email.'</a>'],
            [trans('messages.sender'), e($this->fullname)],
            [trans('messages.state'), e($this->country)],
            [trans('messages.city'), e($this->city)],
            [trans('messages.time'), e($timestamp)],
        ];

        $html = '<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:20px 0 28px;border-collapse:collapse;">';
        foreach ($rows as $row) {
            $html .= '<tr>'
                .'<td style="padding:10px 12px 10px 0;border-bottom:1px solid #eee;color:#9a8c8c;font-size:12px;text-transform:uppercase;letter-spacing:1px;white-space:nowrap;width:1%;">'.e($row[0]).'</td>'
                .'<td style="padding:10px 0;border-bottom:1px solid #eee;color:#2d3748;font-size:15px;">'.$row[1].'</td>'
                .'</tr>';
        }

        return new HtmlString($html.'</table>');
    }

    private function messageBox()
    {
        return new HtmlString(
            '<div style="font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#9a8c8c;margin-bottom:8px;">'.e(trans('messages.msg')).'</div>'
            .'<div style="background:#faf5f5;border-left:4px solid #800000;padding:16px 18px;color:#2d3748;font-size:15px;line-height:1.6;white-space:pre-line;">'.e($this->message).'</div>'
        );
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
