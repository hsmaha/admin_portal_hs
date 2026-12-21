<?php

namespace App\Http\Controllers;

use App\User;
use App\Enquiry;
use App\Incentive;
use Illuminate\Http\Request;
use App\Jobs\MonthlyIncentiveJob;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Mail\MonthlyIncentiveSummary;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function pdf()
    {
        // $users = User::where('id', 13)->get();
        // // $users = User::where('status', 1)->get();
        // $pdfsData = [];
        // foreach ($users as $user) {

        //     $incentives = Incentive::with([
        //         'user:id,name,sur_name',
        //         'enquiry' => function ($query) {
        //             $query->select('id', 'first_name', 'last_name', 'is_agent_enquiry', 'agent_details', 'user_id', 'country_id', 'total_fees');
        //             $query->withSum('payments', 'amount');
        //         },
        //         'enquiry.user:id,name',
        //         'payment.country:id,name',
        //         'payment',
        //         'payment.bank',
        //     ])

        //         ->whereMonth('created_at', date('m'))
        //         ->where(['user_id' => $user->id, 'type' => 'Student Incentive'])
        //         ->latest()
        //         ->get();

        //     if (count($incentives) > 0) {


        //         $grandIncentiveTotal = $incentives->sum('amount');
                

        //         $visaCenterEnquiries = $this->VisaCenterStatusEnquries('all', $user->id);
        //         dd($visaCenterEnquiries);
        //         $visaCenterGrantEnquiries = $this->VisaCenterStatusEnquries('Visa Grant', $user->id);

        //         $pdf = App::make('dompdf.wrapper');
        //         $view = view('invoices.monthly_incentive', compact(
        //             'user',
        //             'incentives',
        //             'grandIncentiveTotal',
        //             'visaCenterEnquiries',
        //             'visaCenterGrantEnquiries'
        //         ))->render();
        //         $pdf->loadHTML($view);
        //         $pdfData = $pdf->output();
        //         $pdfsData[] = $pdfData;
        //     }
        // }

        // Mail::to([
        //     'mshoaibdev@gmail.com',
        //     'mohsin@hsconsultants.net',
        // ])->send(new MonthlyIncentiveSummary($pdfsData, date('F')));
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

            if($enquiry->payments_sum_amount != null){
                $remainingAmount = $enquiry->total_fees - $enquiry->payments_sum_amount;
                if($remainingAmount > 0){
                    return true;
                }
            }else{
                return true;
            }
        });
        return $enquries;
    }
}
