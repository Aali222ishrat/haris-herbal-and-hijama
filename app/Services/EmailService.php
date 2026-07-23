<?php

namespace App\Services;
use App\Mail\OrderStatusMail;
use App\Models\Order;

use Illuminate\Support\Facades\Mail;

class EmailService
{
    public static function send($to, $subject, $message)
    {
        Mail::raw($message, function ($mail) use ($to, $subject) {

            $mail->to($to)
                 ->subject($subject);

        });
    }

    public static function sendOrderMail(
    Order $order,
    $subject,
    $message
)
{
    Mail::to($order->email)
        ->send(
            new OrderStatusMail(
                $order,
                $subject,
                $message
            )
        );
}
}