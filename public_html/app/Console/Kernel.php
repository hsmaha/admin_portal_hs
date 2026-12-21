<?php

namespace App\Console;
use App\Jobs\MonthlyIncentiveJob;
use Illuminate\Console\Scheduling\Schedule;
use App\Console\Commands\SendMonthlyIncentiveCommand;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
        
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('send:monthly-attendance-emails')->everyMinute();
        // $schedule->command('send:monthly-attendance-emails')->monthlyOn(1, '16:44');


        // $schedule->call(function (){
        //     Log::info("my first cron job");
        // })->everyMinute();
        // $schedule->job(new MonthlyIncentiveJob)->dailyAt('10:40');
        // $schedule->job(new MonthlyIncentiveJob)->dailyAt('13:48');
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
