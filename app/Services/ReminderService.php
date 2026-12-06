<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\ReminderSetting;
use App\Models\ReminderHistory;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentReminderMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReminderService
{
    public function sendDueReminders(): void
    {
        $today = Carbon::today();

        $settings = ReminderSetting::where('is_enabled', true)->get();

        foreach ($settings as $setting) {

            if ($setting->timing === 'before') {
                $targetDate = $today->copy()->addDays($setting->days_offset);
            } elseif ($setting->timing === 'after') {
                $targetDate = $today->copy()->subDays($setting->days_offset);
            } else {
                $targetDate = $today->copy();
            }

            $invoices = Invoice::with('customer')
                ->whereDate('due_date', $targetDate)
                ->whereIn('payment_status', [
                    'Unpaid',
                    'Partially Paid',
                    'Overdue'
                ])
                ->where('outstanding_amount', '>', 0)
                ->get();

            foreach ($invoices as $invoice) {

                $history = ReminderHistory::firstOrCreate(
                    [
                        'invoice_id' => $invoice->id,
                        'reminder_setting_id' => $setting->id,
                    ],
                    [
                        'recipient_email' => $invoice->customer->email,
                        'status' => 'failed',
                    ]
                );

                if ($history->wasRecentlyCreated === false &&
                    $history->status === 'sent') {
                    continue;
                }

                // Validate customer email address
if (!filter_var($invoice->customer->email, FILTER_VALIDATE_EMAIL)) {

    $history->update([
        'recipient_email' => $invoice->customer->email,
        'sent_at' => null,
        'status' => 'failed',
        'error_message' => 'Invalid customer email address.',
    ]);

    Log::error('Payment reminder failed: Invalid email address', [
        'invoice_id' => $invoice->id,
        'email' => $invoice->customer->email,
    ]);

    continue;
}

                try {
                    Mail::to($invoice->customer->email)
                        ->send(new PaymentReminderMail($invoice, $setting));

                    $history->update([
                        'recipient_email' => $invoice->customer->email,
                        'sent_at' => now(),
                        'status' => 'sent',
                        'error_message' => null,
                    ]);

                } catch (\Throwable $e) {

                    $history->update([
                        'recipient_email' => $invoice->customer->email,
                        'sent_at' => null,
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);

                    Log::error('Payment reminder failed', [
                        'invoice_id' => $invoice->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }
}
