<?php

namespace App\Console\Commands;

use App\Models\Pledge;
use App\Models\User;
use App\Mail\MonthlyReminderMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendMonthlyReminders extends Command
{
    protected $signature = 'donations:send-monthly-reminders';
    protected $description = 'Send monthly donation reminders to active pledgers';

    public function handle()
    {
        $this->info('Starting monthly reminders...');

        $pledges = Pledge::dueForReminder()->with('user')->get();

        $count = 0;
        foreach ($pledges as $pledge) {
            try {
                Mail::to($pledge->user->email)->send(new MonthlyReminderMail($pledge->user, $pledge));
                $pledge->markReminderSent();
                $count++;
                
                $this->info("Reminder sent to: {$pledge->user->email}");
            } catch (\Exception $e) {
                $this->error("Failed to send reminder to {$pledge->user->email}: " . $e->getMessage());
            }
        }

        $this->info("Monthly reminders completed. Sent: {$count} reminders.");
        return 0;
    }
}