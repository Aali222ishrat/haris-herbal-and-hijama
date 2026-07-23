<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $title;
    public $messageText;

    public function __construct(Order $order, $title, $messageText)
    {
        $this->order = $order;
        $this->title = $title;
        $this->messageText = $messageText;
    }

    public function build()
    {
        return $this
            ->subject($this->title)
            ->view('emails.order-status');
    }
}