<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Models\ReminderSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invoice $invoice;
    public ReminderSetting $setting;

    public function __construct(Invoice $invoice, ReminderSetting $setting)
    {
        $this->invoice = $invoice;
        $this->setting = $setting;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Reminder - Invoice ' . $this->invoice->invoice_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-reminder',
        );
    }
}
