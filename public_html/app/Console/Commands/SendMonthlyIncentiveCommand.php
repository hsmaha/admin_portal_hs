<?php

namespace App\Console\Commands;

use App\User;
use Illuminate\Console\Command;
use App\Jobs\MonthlyIncentiveJob;

class SendMonthlyIncentiveCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'monthly:incentive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Monthly Incentive Report';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        MonthlyIncentiveJob::dispatch();
        // $users = User::where('status', 1)->get();
        // $minutes = 1;
        // foreach($users as $user){
        //     MonthlyIncentiveJob::dispatch($user)
        //     ->delay(now()->addMinutes($minutes));
        //     $minutes+=2;
        // }
    }
}
