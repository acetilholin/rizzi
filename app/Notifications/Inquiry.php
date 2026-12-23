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
            ->line($this->detailsTable());
    }

    private function detailsTable()
    {
        $email = e($this->emailSender);
        $rows = [
            [trans('inquiry.person'), e($this->salutation.' '.$this->fullname)],
            [trans('inquiry.email'), '<a href="mailto:'.$email.'" style="color:#800000;text-decoration:none;">'.$email.'</a>'],
            [trans('inquiry.adults'), e($this->adults)],
            [trans('inquiry.kids'), e($this->kids)],
            [trans('inquiry.board'), e($this->board)],
            [trans('inquiry.arrival'), e($this->arrival)],
            [trans('inquiry.departure'), e($this->departure)],
        ];

        $html = '<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:20px 0 8px;border-collapse:collapse;">';
        foreach ($rows as $row) {
            $html .= '<tr>'
                .'<td style="padding:10px 12px 10px 0;border-bottom:1px solid #eee;color:#9a8c8c;font-size:12px;text-transform:uppercase;letter-spacing:1px;white-space:nowrap;width:1%;">'.e($row[0]).'</td>'
                .'<td style="padding:10px 0;border-bottom:1px solid #eee;color:#2d3748;font-size:15px;">'.$row[1].'</td>'
                .'</tr>';
        }

        return new HtmlString($html.'</table>');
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
