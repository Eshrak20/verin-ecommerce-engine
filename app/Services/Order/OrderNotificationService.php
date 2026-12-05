<?php

namespace App\Services\Order;

use App\Mail\OrderConfirmedMail;
use App\Mail\OrderRequestMail;
use App\Models\AutomationSetting;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class OrderNotificationService
{
    public function sendOrderRequestNotifications(Order $order): void
    {
        $settings = $this->settings();

        if (! ($settings?->auto_admin_order_request_email ?? true)) {
            return;
        }

        $this->sendToAdminRecipients($order, 'request');
    }

    public function sendOrderConfirmationNotifications(Order $order): void
    {
        $settings = $this->settings();

        if ($settings?->auto_customer_order_confirmation_email ?? true) {
            $this->sendToCustomer($order);
        }

        if ($settings?->auto_admin_order_confirmation_email ?? true) {
            $this->sendToAdminRecipients($order, 'confirmation');
        }
    }

    public function sendCustomerConfirmation(Order $order, ?string $customMessage = null): bool
    {
        if (! filled($order->customer_email)) {
            return false;
        }

        $this->sendToCustomer($order, $customMessage);

        return true;
    }

    /** @return list<string> */
    public function adminRecipients(): array
    {
        $settings = $this->settings();
        $roles = collect($settings?->admin_order_notification_roles ?? [])
            ->filter(fn (mixed $role): bool => is_string($role) && $role !== '')
            ->values();

        $query = User::query()
            ->where('is_active', true)
            ->whereNotNull('email')
            ->where('is_guest', false);

        if ($roles->isNotEmpty()) {
            $query->role($roles->all());
        }

        $recipients = $query->pluck('email')->all();

        if ($roles->isNotEmpty()) {
            return array_values(array_unique($recipients));
        }

        return collect(config('mail.order_notification_emails', []))
            ->filter(fn (string $email): bool => filter_var($email, FILTER_VALIDATE_EMAIL) !== false)
            ->unique()
            ->values()
            ->all();
    }

    private function sendToCustomer(Order $order, ?string $customMessage = null): void
    {
        $email = trim((string) $order->customer_email);

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        Mail::to($email)->queue(new OrderConfirmedMail($order, $customMessage));
    }

    private function sendToAdminRecipients(Order $order, string $event): void
    {
        foreach ($this->adminRecipients() as $recipient) {
            Mail::to($recipient)->queue(new OrderRequestMail($order, $event));
        }
    }

    private function settings(): ?AutomationSetting
    {
        return AutomationSetting::query()->where('scope', 'global')->first();
    }
}
