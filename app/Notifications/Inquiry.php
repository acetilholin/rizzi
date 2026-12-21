<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class Inquiry extends Notification
{
    use Queueable;

    public $salutation, $fullname, $emailSender, $adults, $kids, $board, $arrival, $departure;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($salutation, $fullname, $emailSender, $adults, $kids, $board, $arrival, $departure)
    {
        $this->salutation = $salutation;
        $this->fullname = $fullname;
        $this->emailSender = $emailSender;
        $this->adults = $adults;
        $this->kids = $kids;
        $this->board = $board;
        $this->arrival = $arrival;
        $this->departure = $departure;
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
        return (new MailMessage)
            ->from(env('MAIL_FROM_ADDRESS'))
            ->replyTo($this->emailSender, $this->fullname)
            ->cc(env('MAIL_CC_INQUIRY', 'kosmina.gregor@gmail.com'))
            ->subject(trans('inquiry.newInquiry'))
            ->line(trans('inquiry.newInquiryTitle') .':')
            ->line(new HtmlString('<b>'.trans('inquiry.person').'</b>: '.$this->salutation.' '.$this->fullname))
            ->line(new HtmlString('<b>'.trans('inquiry.email').'</b>: '.$this->emailSender))
            ->line(new HtmlString('<b>'.trans('inquiry.adults').'</b>: '.$this->adults))
            ->line(new HtmlString('<b>'.trans('inquiry.kids').'</b>: '.$this->kids))
            ->line(new HtmlString('<b>'.trans('inquiry.board').'</b>: '.$this->board))
            ->line(new HtmlString('<b>'.trans('inquiry.arrival').'</b>: '.$this->arrival))
            ->line(new HtmlString('<b>'.trans('inquiry.departure').'</b>: '.$this->departure));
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
