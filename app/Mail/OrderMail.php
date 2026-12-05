<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * One email per order event. Types: placed, paid, shipped, completed (to the buyer) and admin_paid (to the admin).
 */
class OrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public const TYPES = ['placed', 'paid', 'shipped', 'completed', 'admin_paid'];

    public function __construct(public Order $order, public string $type)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __("mail.{$this->type}.subject", ['number' => $this->order->order_number]),
        );
    }

    public function content(): Content
    {
        $order = $this->order->loadMissing('items');

        return new Content(
            markdown: 'mail.order',
            with: [
                'order' => $order,
                'type' => $this->type,
                'trackUrl' => url('/track-order?'.http_build_query([
                    'order_number' => $order->order_number,
                    'contact' => $order->customer_email,
                ])),
                'paymentUrl' => $order->payment_url ? url($order->payment_url) : null,
                'adminUrl' => url(config('soulensis.admin.path', 'admin').'/orders/'.$order->id),
            ],
        );
    }
}
