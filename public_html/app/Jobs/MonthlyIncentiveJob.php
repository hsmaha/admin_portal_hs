<?php

namespace App\Jobs;

use App\User;
use App\Enquiry;
use App\Incentive;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Mail\MonthlyIncentiveSummary;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class MonthlyIncentiveJob implements ShouldQueue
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
        $users = User::where('status', 1)->get();
        $pdfsData = [];
        $counter = 0;
        foreach ($users as $user) {

            $incentives = Incentive::with([
                'user:id,name,sur_name',
                'enquiry' => function ($query) {
                    $query->select('id', 'first_name', 'last_name', 'is_agent_enquiry', 'agent_details', 'user_id','total_fees');
                    $query->withSum('payments', 'amount');
                },
                'enquiry.user:id,name',
                'payment.country:id,name',
                'payment',
                'payment.bank',
            ])

            ->whereMonth('created_at', date('m'))
            ->where(['user_id' => $user->id, 'type' => 'Student Incentive', 'status' => 0])
            ->latest()
            ->get();

            if (count($incentives) > 0) {

                $grandIncentiveTotal = $incentives->sum('amount');
                

                $visaCenterEnquiries = $this->VisaCenterStatusEnquries('all', $user->id);
                $visaCenterGrantEnquiries = $this->VisaCenterStatusEnquries('Visa Grant', $user->id);

                $pdf = App::make('dompdf.wrapper');
                $view = view('invoices.monthly_incentive', compact(
                    'user',
                    'incentives',
                    'grandIncentiveTotal',
                    'visaCenterEnquiries',
                    'visaCenterGrantEnquiries'
                ))->render();
                $pdf->loadHTML($view);
                $pdfData = $pdf->output();
                $pdfsData[$counter]['pdf'] = $pdfData;
                $pdfsData[$counter]['name'] = $user->name;
            }
            $counter++;
        }

        Mail::to([
            'hs.mahakhan@gmail.com',
            // 'ahmed@hsconsultants.net',
            //'mohsin@hsconsultants.net',
            // 'humail@hsconsultants.net',
        ])->send(new MonthlyIncentiveSummary($pdfsData, date('F')));

    }

    
    public function VisaCenterStatusEnquries($status, $userId){

        $enquries = Enquiry::query()
        ->with([
            'country:id,name',
        ])
        ->where([
            'user_id'=> $userId,
            'process_status' => 'visa-center',
        ])
        ->withSum('payments', 'amount')
        ->whereHas('activities')
        ->visaStatus($status)
        ->latest()
        ->get()->filter(function($enquiry){
            if($enquiry->total_fees == null && $enquiry->is_payment_cleared){
                return false;
            } elseif($enquiry->total_fees == null && $enquiry->is_payment_waived){
                return false;
            }else{
                if($enquiry->payments_sum_amount != null){
                    $remainingAmount = $enquiry->total_fees - $enquiry->payments_sum_amount;
                    if($remainingAmount > 0){
                        return true;
                    }
                }else{
                    return true;
                }
            }
        });
        return $enquries;
    }

}
