<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\MonthlyAttendanceJob;

class SendMonthlyAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:monthly-attendance-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send monthly attendance PDF to each user';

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
        MonthlyAttendanceJob::dispatch();
    }
}
