<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ReminderService;

class SendPaymentReminders extends Command
{
    protected $signature = 'reminders:send';

    protected $description = 'Send scheduled payment reminders';

    public function handle(ReminderService $reminderService)
    {
        $this->info('Starting payment reminder process...');

        $reminderService->sendDueReminders();

        $this->info('Payment reminder process completed successfully.');

        return Command::SUCCESS;
    }
}
