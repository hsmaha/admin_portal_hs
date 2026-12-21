<?php

namespace App\Jobs;
use App\User;

use App\AttendanceLog;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Mail\MonthlyAttendanceMail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class MonthlyAttendanceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 5;

    public $maxExceptions = 3;

    public $timeout = 120;

    public $failOnTimeout = true;

    public $deleteWhenMissingModels = true;

    // public $backoff = 3;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {  
        // $users = User::all();
        $user=User::find(85);
        $pdfsData = [];
        $lastMonth = now()->subMonth();
        // foreach ($users as $user) {
            $attendanceLogs = AttendanceLog::where('user_id', $user->id)
                ->whereMonth('date', $lastMonth->month)
                ->whereYear('date', $lastMonth->year)
                ->get();

            // if ($attendanceLogs->isEmpty()) {
            //     continue; 
            // }
            
            $pdf = App::make('dompdf.wrapper');
            $view = view('invoices.monthly_attendance', compact(
                    'user',
                    'attendanceLogs',
                    'lastMonth'
                ))->render();
                $pdf->loadHTML($view);
                $pdf->setPaper('A4', 'landscape');
                $pdfData = $pdf->output();
                $pdfsData['pdf'] = $pdfData;
                $pdfsData['name'] = $user->name;
           
            Mail::to($user->email)->cc('hs.mahakhan@gmail.com')->send(new MonthlyAttendanceMail($user, $pdfsData,$lastMonth->format('F Y')));

        // }
    }

}
