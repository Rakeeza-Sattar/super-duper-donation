<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\SendMonthlyReminders::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Send monthly reminders every day at 9 AM
        $schedule->command('donations:send-monthly-reminders')
                 ->dailyAt('09:00')
                 ->withoutOverlapping();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}