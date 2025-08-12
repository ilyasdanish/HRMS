<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
//        $schedule->command('leave:reset-leave-balances')->daily();
//        $schedule->command('demotions:apply')->hourly();
//        $schedule->command('promotions:apply')->hourly();
//        $schedule->command('attendance:check-missing')->hourly(); // adjust time to run after all shifts end
//        $schedule->command('notify:document-expiry')->hourly();
//        $schedule->command('surveys:assign-repeat')->daily();
//        $schedule->command('activities:create-weekly')->sundays()->at('00:01');

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
