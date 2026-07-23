<?php

namespace App\Services;

use App\Models\Order;
use App\Models\AdminNotification;
use App\Services\WhatsAppService;
use App\Services\EmailService;

class NotificationService
{
    // Customer ne Order Place kiya
    public static function orderPlaced(Order $order)
    {
        $link = route('admin.orders.show', $order);

$notification = AdminNotification::create([
    'title'   => 'New Order',
    'message' => 'New Order #'.$order->order_no.' has been placed.',
    'type'    => 'order',
    'icon'    => 'fa-solid fa-cart-shopping',
    'color'   => 'success',
    'reference_id'   => $order->id,
    'reference_type' => Order::class,
    'is_read' => false,
    'link'    => $link,
]);



        // WhatsApp Admin
        WhatsAppService::send(
            env('ADMIN_WHATSAPP'),
            "🛒 New Order Received\nOrder No: ".$order->order_no
        );

       EmailService::sendOrderMail(

    $order,

    'New Order Received',

    'A new order has been placed on Haris Herbal Store.'

);
    }

    // Admin ne Order Confirm kiya
    public static function orderConfirmed(Order $order)
    {
        // WhatsApp Customer
        WhatsAppService::send(
            $order->phone,
            "✅ Your Order has been confirmed.\nOrder No: ".$order->order_no
        );

        // Email Customer
        EmailService::send(
            $order->email,
            'Order Confirmed',
            'Dear '.$order->customer_name.', Your order has been confirmed. Order No: '.$order->order_no
        );
    }

    // Payment Received
    public static function paymentReceived(Order $order)
    {
        AdminNotification::create([
            'title'   => 'Payment Received',
            'message' => 'Payment received for Order #'.$order->order_no,
            'type'    => 'payment',
            'is_read' => false,
        ]);

        // WhatsApp Customer
        WhatsAppService::send(
            $order->phone,
            "💰 Payment received successfully.\nOrder No: ".$order->order_no
        );

        

        EmailService::sendOrderMail(

    $order,

    'Payment Received',

    'We have successfully received your payment. Thank you for your purchase. Your order is now being processed.'

);
    }

    public static function paymentReceiptUploaded($order)
{
    AdminNotification::create([

        'type' => 'payment',

        'title' => 'Payment Receipt Re-uploaded',

        'message' => 'Customer uploaded a new payment receipt for Order #'.$order->order_no,

        'icon' => 'fa-solid fa-receipt',

        'color' => 'warning',

        'reference_id' => $order->id,

        'reference_type' => Order::class,

        'link' => route('admin.orders.show', $order),

    ]);
}
   
}