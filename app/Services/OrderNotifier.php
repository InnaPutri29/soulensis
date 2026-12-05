<?php

namespace App\Services;

use App\Mail\OrderMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends order emails. A mail failure is reported but never breaks checkout, payment webhooks or admin actions.
 */
class OrderNotifier
{
    public function placed(Order $order): void
    {
        $this->toCustomer($order, 'placed');
    }

    public function paid(Order $order): void
    {
        $this->toCustomer($order, 'paid');

        foreach ($this->adminEmails() as $email) {
            $this->send($email, new OrderMail($order, 'admin_paid'), 'id');
        }
    }

    public function shipped(Order $order): void
    {
        $this->toCustomer($order, 'shipped');
    }

    public function completed(Order $order): void
    {
        $this->toCustomer($order, 'completed');
    }

    private function toCustomer(Order $order, string $type): void
    {
        if (filled($order->customer_email)) {
            $this->send($order->customer_email, new OrderMail($order, $type), $order->locale ?: 'id');
        }
    }

    /**
     * @return list<string>
     */
    private function adminEmails(): array
    {
        $configured = config('soulensis.admin.notify_email');

        if (filled($configured)) {
            return array_values(array_filter(array_map('trim', explode(',', $configured))));
        }

        return User::where('is_admin', true)->pluck('email')->all();
    }

    private function send(string $to, OrderMail $mail, string $locale): void
    {
        try {
            Mail::to($to)->locale($locale)->send($mail);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
