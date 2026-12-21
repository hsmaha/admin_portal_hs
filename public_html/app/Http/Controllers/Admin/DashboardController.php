<?php

namespace App\Http\Controllers\Admin;

use App\Application;
use App\DailyAttendance;
use App\Enquiry;
use App\EnquiryActivityLog;
use App\Http\Controllers\Controller;
use App\Incentive;
use App\Payment;
use App\Setting;
use App\Target;
use App\AttendanceLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DateTime;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function statistics(Request $request)
    {
        $statistics = [];
        $user = auth()->user();
        $userRegions = $user->province_id;
        $islamabadRegionId = 1;
        $lahoreRegionId = 2;
        $karachiRegionId = 3;
        $role = $user->load('roles');
        $roleName = $role->roles->first()->name;

        $settings = array_pluck(Setting::get()->toArray(), 'value', 'key');
        $now = Carbon::now();
        $start = $now->startOfWeek(Carbon::SUNDAY);
        $end = $now->endOfWeek(Carbon::SATURDAY);

        $isOpManager = $user->hasRole('Operations Manager');

        $isAdmin = $user->hasRole('Administrator');
        $isCounselor = $user->hasRole('Counselor');
        $branchManager = $user->hasRole('Branch Manager');

        // $targets = Target::query()
        //     ->with('province')
        //     ->withCount(['target_enquiries' => function ($query) {
        //         $query->whereHas('enquiry', function ($query) {
        //             $query->where([
        //                 'process_status' => 'target',
        //             ]);

        //             $query->UserRoleCondition();
        //         });
        //     }])
        //     ->where('province_id', '!=', 5)
        //     ->orderBy('title', 'ASC')
        //     ->where([
        //         'dashboard_active' => 1,
        //         'status' => 1,
        //     ])->get();

        // foreach ($targets as $target) {

        //     $regionVisaCenter = EnquiryActivityLog::query()
        //         ->whereHas('enquiry', function ($query) use ($target) {
        //             $query
        //                 ->where([
        //                     'process_status' => 'visa-center',
        //                     'visa_status' => 'Visa Grant',
        //                     'province_id' => $target->province_id,
        //                 ])
        //                 // ->whereDate('created_at', '>=', $target->start_month)
        //                 // ->whereDate('created_at', '<=', $target->end_month)
        //                 ->userRoleCondition();
        //         })
        //         ->whereDate('date', '>=', $target->start_month)
        //         ->whereDate('date', '<=', $target->end_month)
        //         ->where([
        //             'process_status' => 'visa-center',
        //             'activity' => 'Visa Grant',
        //         ])
        //         ->count();

        //     $regionVisaDeposit = EnquiryActivityLog::query()
        //         ->whereHas('enquiry', function ($query) use ($target) {
        //             $query
        //                 ->where([
        //                     // 'process_status' => 'visa-center',
        //                     // 'visa_status' => 'Deposit Paid',
        //                     'province_id' => $target->province_id,
        //                 ])
        //                 // ->whereDate('created_at', '>=', $target->start_month)
        //                 // ->whereDate('created_at', '<=', $target->end_month)
        //                 ->userRoleCondition();
        //         })
        //         ->whereDate('date', '>=', $target->start_month)
        //         ->whereDate('date', '<=', $target->end_month)
        //         ->where([
        //             'process_status' => 'visa-center',
        //             'activity' => 'Deposit Paid',
        //         ])
        //         ->count();

        //     $regionVisaApplication = EnquiryActivityLog::query()
        //         ->whereHas('enquiry', function ($query) use ($target) {
        //             $query
        //                 ->where([
        //                     // 'process_status' => 'visa-center',
        //                     // 'visa_status' => 'Visa Application Submit',
        //                     'province_id' => $target->province_id,
        //                 ])
        //                 // ->whereDate('created_at', '>=', $target->start_month)
        //                 // ->whereDate('created_at', '<=', $target->end_month)
        //                 ->userRoleCondition();
        //         })

        //         ->whereDate('date', '>=', $target->start_month)
        //         ->whereDate('date', '<=', $target->end_month)
        //         ->where([
        //             'process_status' => 'visa-center',
        //             'activity' => 'Visa Application Submit',
        //         ])
        //         ->count();
        //     $target->chartMeta = [
        //         'Visa Grant' => $regionVisaCenter,
        //         'Deposit Tuition Fees' => $regionVisaDeposit,
        //         'Visa Application Submit' => $regionVisaApplication,
        //     ];
        //     $regionTotal = $regionVisaCenter + $regionVisaDeposit + $regionVisaApplication;
        //     $target->regionRatio = round((100 * $regionTotal) / $target->user_target, 2);
        // }

        // $regionsTargets = $targets->groupBy(function ($target) {
        //     return $target->year;
        // })->toArray();

        // working and used
        $qr_visited = Enquiry::Query()
            ->where('type', 'qrcode')
            ->userRoleCondition()
            ->count();
        $leads = Enquiry::Query()
            ->where('process_status', 'None')
            ->userRoleCondition()
            ->count();

        $completed_applications = Application::Query()
            ->where('status', 'Completed')
            ->userRoleCondition()
            ->count();

        $userId = $user->id;
        $consultancy = Payment::Query()
            ->when($isCounselor, function ($query) use ($userId) {
                $query->whereHas('enquiry', function ($query2) use ($userId) {
                    $query2->where('user_id', $userId);
                });
            })
            ->when($isOpManager, function ($query) use ($user) {
                $query->whereHas('enquiry', function ($query2) use ($user) {
                    $query2->where('province_id', $user->province_id);
                });
            })
            ->sum('amount');

            $yearlyAmounts = DB::table('payments')
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') AS month, SUM(amount) AS total_amount")
                ->whereBetween('created_at', [
                    now()->subMonths(11)->startOfMonth()->toDateTimeString(),
                    now()->endOfMonth()->toDateTimeString()
                ])
                ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
                ->orderByRaw("DATE_FORMAT(created_at, '%Y-%m')")
                ->get();
            
            $consultancyYears = $yearlyAmounts->map(function ($item) {
                $monthName = DateTime::createFromFormat('!m', explode('-', $item->month)[1])->format('F');
                return [
                    'month' => $monthName,
                    'year' => explode('-', $item->month)[0],
                ];
            });
            
            $consultancyTotal = $yearlyAmounts->map(function ($item) {
                return $item->total_amount; // Use object syntax
            });

            // Claimed incentive (status = 1) deduction. Floor incentive is half of
            // each claimed incentive's amount, so the combined deduction (claimed
            // incentive + floor incentive) equals 1.5x the claimed incentive total.
            $incentiveDeductionMultiplier = 1.5;

            $yearlyIncentiveAmounts = DB::table('incentives')
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') AS month, SUM(amount) AS total_incentive")
                ->where('status', 1)
                ->whereBetween('created_at', [
                    now()->subMonths(11)->startOfMonth()->toDateTimeString(),
                    now()->endOfMonth()->toDateTimeString()
                ])
                ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
                ->orderByRaw("DATE_FORMAT(created_at, '%Y-%m')")
                ->get()
                ->pluck('total_incentive', 'month');

            $consultancyNetTotal = $yearlyAmounts->map(function ($item) use ($yearlyIncentiveAmounts, $incentiveDeductionMultiplier) {
                $incentiveTotal = (float) ($yearlyIncentiveAmounts[$item->month] ?? 0);
                return $item->total_amount - ($incentiveTotal * $incentiveDeductionMultiplier);
            });

        // Daily Stats
        $daily_consultancy = Payment::Query()
            ->select('amount', 'created_at', 'user_id')
            ->whereDate('created_at', Carbon::today())
            ->when(!$isAdmin, function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get()
            ->pluck('amount');

        $daily_incentive_total = Incentive::Query()
            ->where('status', 1)
            ->whereDate('created_at', Carbon::today())
            ->when(!$isAdmin, function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->sum('amount');
        $daily_consultancy_net = $daily_consultancy->sum() - ($daily_incentive_total * $incentiveDeductionMultiplier);

        $daily_applications = Application::Query()
            ->where('status', 'Completed')
            ->whereDate('created_at', Carbon::today())
            ->userRoleCondition()
            ->count();

        $daily_vsia_grants = EnquiryActivityLog::Query()
            ->where([
                'activity' => 'Visa Grant',
            ])
            ->whereDate('date', Carbon::today())
            ->userRoleCondition()
            ->count();

        $daily_deposit_visacenter = EnquiryActivityLog::Query()
            ->where([
                'activity' => 'Deposit Paid',
            ])
            ->whereDate('date', Carbon::today())
            ->userRoleCondition()
            ->count();

        $daily_leads = Enquiry::Query()
            ->with('province')
            ->where('process_status', 'None')
            ->whereDate('created_at', Carbon::today())
            ->userRoleCondition()
            ->select('province_id', \DB::raw('count(*) as total'))
            ->groupBy('province_id')
            ->get();

        $daily_important_leads = Enquiry::Query()
            ->where('status', 'Important')
            ->where('process_status', 'None')
            ->whereDate('created_at', Carbon::today())
            ->userRoleCondition()
            ->count();

        // Weekly Stats

        // $sevenDays = Carbon::now()->subDays(7)->format('Y-m-d');
        $weekly_consultancy = Payment::Query()
            ->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])
            ->select('amount')
            ->when(!$isAdmin, function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get()
            ->pluck('amount');

        $weekly_incentive_total = Incentive::Query()
            ->where('status', 1)
            ->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])
            ->when(!$isAdmin, function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->sum('amount');
        $weekly_consultancy_net = $weekly_consultancy->sum() - ($weekly_incentive_total * $incentiveDeductionMultiplier);

        $weekly_applications = Application::Query()
            ->where('status', 'Completed')
            ->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])
            ->userRoleCondition()
            ->count();

        $weekly_vsia_grants = EnquiryActivityLog::Query()
            ->where([
                'activity' => 'Visa Grant',
            ])
            ->whereBetween('date', [Carbon::now()->subDays(7), Carbon::now()])
            ->userRoleCondition()
            ->count();

        $weekly_deposit_visacenter = EnquiryActivityLog::Query()
            ->where([
                'activity' => 'Deposit Paid',
            ])
            ->whereBetween('date', [Carbon::now()->subDays(7), Carbon::now()])
            ->userRoleCondition()
            ->count();

        $weekly_leads = Enquiry::Query()
            ->with('province')
            ->where('process_status', 'None')
            ->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])
            ->userRoleCondition()
            ->select('province_id', \DB::raw('count(*) as total'))
            ->groupBy('province_id')
            ->get();

        $weekly_important_leads = Enquiry::Query()
            ->where('status', 'Important')
            ->where('process_status', 'None')
            ->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])
            ->userRoleCondition()
            ->count();

        // Monthly Stats
        $monthly_consultancy =DB::table('payments')
        ->whereBetween('created_at', [
            now()->startOfMonth()->toDateTimeString(), // Adjust the start date if needed
            now()->toDateTimeString()                 // Adjust the end date if needed
        ])
        ->sum('amount');

        $monthly_incentive_total = Incentive::Query()
            ->where('status', 1)
            ->whereBetween('created_at', [
                now()->startOfMonth()->toDateTimeString(),
                now()->toDateTimeString()
            ])
            ->when(!$isAdmin, function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->sum('amount');
        $monthly_consultancy_net = $monthly_consultancy - ($monthly_incentive_total * $incentiveDeductionMultiplier);


        // DB::table('payments')
        // ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') AS month, SUM(amount) AS total_amount")
        // ->whereBetween('created_at', [
        //     now()->subMonths(11)->startOfMonth()->toDateTimeString(),
        //     now()->endOfMonth()->toDateTimeString()
        // ])
        // ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
        // ->orderByRaw("DATE_FORMAT(created_at, '%Y-%m')")
        // ->get();
        // Payment::Query()
        //     ->whereBetween('created_at', [
        //         Carbon::now()->subDays(30),
        //         Carbon::now(),
        //     ])
        //     ->when(!$isAdmin, function ($query) use ($user) {
        //         $query->where('user_id', $user->id);
        //     })
        //     ->select('amount')
        //     ->get()
        //     ->pluck('amount');

        $monthly_applications = Application::Query()
            ->where('status', 'Completed')
            ->whereBetween('updated_at', [
                Carbon::now()->subDays(30),
                Carbon::now(),
            ])
            ->userRoleCondition()
            ->count();

        $monthly_vsia_grants = EnquiryActivityLog::Query()
            ->where([
                'activity' => 'Visa Grant',
            ])
            ->whereBetween('date', [
                Carbon::now()->subDays(30),
                Carbon::now(),
            ])
            ->userRoleCondition()
            ->count();

        $monthly_deposit_visacenter = EnquiryActivityLog::Query()
            ->where([
                'activity' => 'Deposit Paid',
            ])
            ->whereBetween('date', [
                Carbon::now()->subDays(30),
                Carbon::now(),
            ])
            ->userRoleCondition()
            ->count();

        $monthly_leads = Enquiry::Query()
            ->with('province')
            ->where('process_status', 'None')
            ->whereBetween('created_at', [
                Carbon::now()->subDays(31),
                Carbon::now(),
            ])
            ->userRoleCondition()
            ->select('province_id', \DB::raw('count(*) as total'))
            ->groupBy('province_id')
            ->get();

      
        $monthly_important_leads = Enquiry::Query()
            ->where('status', 'Important')
            ->where('process_status', 'None')
            ->whereBetween('created_at', [
                Carbon::now()->subDays(31),
                Carbon::now(),
            ])
            ->userRoleCondition()
            ->count();

        // Daily Attendance
        $punctual_users = AttendanceLog::with([
            'user:id,name,avatar,designation',
        ])->punctualUsers()->get();

        $absent_users = AttendanceLog::with([
            'user:id,name,avatar,designation',
        ])->absentUsers()->get(); 
        $late_users = AttendanceLog::with([
            'user:id,name,avatar,designation',
        ])->lateUsers()->get();

        // Top University Applications
        $top_universites = Application::with('university:id,title')
            ->select('university_id', \DB::raw("COUNT('university_id') AS rank"))
            ->where('status', 'Completed')
            ->orderBy('rank', 'desc')
            ->groupBy('university_id')
            ->userRoleCondition()
            ->limit(20)
            ->get()->map(function ($item) {
            return ['rank' => $item->rank, 'title' => $item->university->title];
        });

        $application_top_universities_titles = $top_universites->pluck('title');
        $application_top_universities_ranks = $top_universites->pluck('rank');


        // $statistics['regions_targets'] = $regionsTargets;
        $statistics['qr_visited'] = $qr_visited;
        $statistics['leads'] = $leads;
        $statistics['completed_applications'] = $completed_applications;
        $statistics['consultancy'] = number_format($consultancy, 0);
        $statistics['consultancyYears'] = $consultancyYears;
        $statistics['consultancyTotal'] = $consultancyTotal;
        $statistics['consultancyNetTotal'] = $consultancyNetTotal;

        $statistics['daily_consultancy'] = $daily_consultancy;
        $statistics['daily_consultancy_net'] = $daily_consultancy_net;
        $statistics['daily_applications'] = $daily_applications;
        $statistics['daily_vsia_grants'] = $daily_vsia_grants;
        $statistics['daily_deposit_visacenter'] = $daily_deposit_visacenter;
        $statistics['daily_leads'] = $daily_leads;

        $statistics['weekly_consultancy'] = $weekly_consultancy;
        $statistics['weekly_consultancy_net'] = $weekly_consultancy_net;
        $statistics['weekly_applications'] = $weekly_applications;
        $statistics['weekly_vsia_grants'] = $weekly_vsia_grants;
        $statistics['weekly_deposit_visacenter'] = $weekly_deposit_visacenter;
        $statistics['weekly_leads'] = $weekly_leads;

        $statistics['monthly_consultancy'] = $monthly_consultancy;
        $statistics['monthly_consultancy_net'] = $monthly_consultancy_net;
        $statistics['monthly_applications'] = $monthly_applications;
        $statistics['monthly_vsia_grants'] = $monthly_vsia_grants;
        $statistics['monthly_deposit_visacenter'] = $monthly_deposit_visacenter;
        $statistics['monthly_leads'] = $monthly_leads;
        $statistics['application_top_universities_titles'] = $application_top_universities_titles;
        $statistics['application_top_universities_ranks'] = $application_top_universities_ranks;
        $statistics['punctual_users'] = $punctual_users;
        $statistics['absent_users'] = $absent_users;
        $statistics['late_users'] = $late_users;

        return response()->json($statistics);
    }
}
