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
		error_log(sprintf('>>> Entering schedule($schedule=%s)', is_scalar($schedule) ? $schedule : gettype($schedule)));
        // $schedule->command('inspire')->hourly();
		error_log(sprintf('<<< Exiting schedule($schedule=%s)', is_scalar($schedule) ? $schedule : gettype($schedule)));
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
		error_log(sprintf('>>> Entering commands()'));
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
		error_log(sprintf('<<< Exiting commands()'));
    }
}
