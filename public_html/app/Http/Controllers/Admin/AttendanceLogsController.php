<?php

namespace App\Http\Controllers\Admin;

use App\Holiday;
use App\HsEmployee;
use App\AttendanceLog;
use App\EmployeeSalary;
use App\DailyAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AttendanceLogsImport;
use App\Imports\DailyAttendanceLogsImport;
use App\Http\Resources\AttendanceLogResources;
use App\User;
use App\AnnualLeave;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendLeaveApp;
use App\Mail\SubmitLeaveApp;
use Illuminate\Support\Facades\Log;
use Exception;

class AttendanceLogsController extends Controller
{
    public function fetchAttendanceLogs(Request $request)
    {
       $user = auth()->user();
    $userId = $request->user_id;
    $isAdmin = $user->hasPermissionTo('attendance_view_all');

    // Default to provided date or fallback
    // $targetDate = $request->start_date;

    // if (!$targetDate) {
    //     // Admin: check for today, else fallback to yesterday
    //     $today = now()->toDateString();
    //     $hasTodayData = AttendanceLog::whereDate('date', $today)->exists();
    //     $targetDate = $hasTodayData ? $today : now()->subDay()->toDateString();
    //     $request->merge(['start_date' => $targetDate]); // inject into request for filter
    // }

    // Employee 87 additionally oversees employees 88, 89, 90 and 91,
    // so their own attendance logs stay visible to them without granting
    // the broader attendance_view_all permission.
    $extraVisibleUserIds = [
        87 => [88, 89, 90, 91],
    ];

    // The frontend auto-sends the viewer's own user_id as a filter for
    // non-admin roles. For a viewer with extra visible ids, that default
    // would re-narrow the query back down to just themselves, so drop it
    // and let the whereIn below stand. An intentional drill-down into one
    // specific visible user_id (a value other than their own) still works.
    if (!$isAdmin && isset($extraVisibleUserIds[$user->id]) && (int) $request->user_id === (int) $user->id) {
        $request->request->remove('user_id');
    }

    $logs = AttendanceLog::with(['user:id,name,avatar'])
        ->when(!$isAdmin, function ($query) use ($user, $extraVisibleUserIds) {
            $visibleUserIds = array_merge([$user->id], $extraVisibleUserIds[$user->id] ?? []);
            $query->whereIn('user_id', $visibleUserIds);
        })
        ->applyFilters($request)
        ->orderBy('date', 'DESC')
        ->get();

    return response()->json([
        'status' => true,
        'logs' => $logs,
        'date_shown' => $request->start_date ,
    ]);  



        // $logs = AttendanceLog::
        // with([
        //     'user:id,name,avatar',
        // ])
        // ->
        // applyFilters($request)
        // // ->orderBy('date', 'DESC')
        // ->get();
        // return response()->json([
        //     'status' => true,
        //     'logs' => $logs, 
        // ]);
        
                // $totalAttendaceTime = AttendanceLog::query()
                // ->selectRaw('SEC_TO_TIME( SUM( TIME_TO_SEC( attendance_time) ) ) as totalTime')
                // ->applyFilters($request)
                // ->first();
        
                // $totalAbsents = $logs->where('is_absent', 1)->count();
             
        // return new AttendanceLogResources([ 
        //     'logs' => $logs, 
        //     'totalAttendaceTime' => $totalAttendaceTime,
        //     'totalAbsents'=> collect(['totalAbsents' =>$totalAbsents])
        // ]);
    }

    public function attendanceReport(){
        
    }
    public function attendanceImport(Request $request)
    {
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => ['required', 'mimes:xlsx, csv, xls'],
            ]);

            Excel::import(new AttendanceLogsImport(), $request->file('file'), null, \Maatwebsite\Excel\Excel::XLSX);
            // XLS
            // XLSX

            return response()->json([
                'status' => true,
                'message' => 'Attendance Logs Successfully imported.',
            ]);
        }
    }

    public function dailyAttendanceImport(Request $request)
    {
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => ['required', 'mimes:xlsx,csv,xls'],
            ]);

            // DailyAttendance::query()->delete();

            Excel::import(new DailyAttendanceLogsImport(), $request->file('file'), null, \Maatwebsite\Excel\Excel::XLSX);
            // XLS
            // XLSX

            return response()->json([
                'status' => true,
                'message' => 'Attendance Logs Successfully imported.',
            ]);
        }
    } 

    public function storeHolidays(Request $request)
    {
        Holiday::truncate();

        $holidays = [];
        foreach ($request->all() as $key => $holiday) {
            $holidays[$key]['date'] = $holiday['date'];
            $holidays[$key]['description'] = $holiday['description'];
        }
        Holiday::insert($holidays);

        return response()->json([
            'status' => true,
            'message' => 'Holidays Successfully updated.',
        ]);
    }

    public function fetchHolidays(Request $request)
    {
        return Holiday::all();
    }

    public function fetchCalendarLogs(Request $request)
    {
        $logs = AttendanceLog::Query()
        ->applyFilters($request)
        ->orderBy('date', 'DESC')
        ->get();

        $attendance = [];

        foreach ($logs as $key => $log) {
            $attendance[$key]['id'] = $log->id;
            $attendance[$key]['startDate'] = $log->date;

            if ($log->is_absent) {
                if($this->isHoliday($log->date) != null){
                    $attendance[$key]['title'] = $this->isHoliday($log->date);
                }else{
                    $attendance[$key]['title'] = 'Leave';
                }
                $attendance[$key]['classes'] = 'bg-danger text-white';
            } elseif ($log->late != null) {
                $attendance[$key]['title'] = 'In:'.date('h:i A', strtotime($log->check_in)).'<br/>Out:'.date('h:i A', strtotime($log->check_out)).'<br/>Late:'.$log->late;
                $attendance[$key]['classes'] = 'bg-warning text-white';
            } else {
                $attendance[$key]['title'] = 'In:'.date('h:i A', strtotime($log->check_in)).'<br/>Out:'.date('h:i A', strtotime($log->check_out));
                $attendance[$key]['classes'] = 'bg-primary text-white';
            }
        }

        return $attendance;
    }

    public function isWeekend($date)
    {
        return date('N', strtotime($date)) >= 6;
    }

    public function isHoliday($date)
    {
        return $this->checkHoliday($date);
    }

    public function checkHoliday($date)
    {
        if (date('l', strtotime($date)) == 'Sunday') {
            return 'Off';
        } else {
            $receivedDate = date('Y-m-d', strtotime($date));

            $holidays = Holiday::get()->toArray();

            foreach ($holidays as $holiday) {
                if ($receivedDate == $holiday['date']) {
                    return $holiday['description'];
                }
            }
        }
    }

    public function getDifference(Request $request){
        $timeDifference=$request->lateTime;
        list($hours, $minutes) = explode(':', $timeDifference);
        $totalMinutes = (int)$hours * 60 + (int)$minutes;
        $intervals = floor($totalMinutes / 5);
        $amount = $intervals * 300;

        return $amount ." ".$totalMinutes;
    } 
    public function sentTest(){
        $userTo1='923022751104';
        $message="hello mahi";
        sendMessage($userTo1, $message);
    }
    function autoRound($value, $threshold = 0.5) {
        // Calculate the decimal part
        $decimalPart = $value - floor($value);
    
        // Use ceil if the decimal part is greater than or equal to the threshold
        if ($decimalPart >= $threshold) {
            return ceil($value);
        }
    
        // Otherwise, use floor
        return floor($value);
    }
    public function getAttendance($id){
        
        $userdetails=HsEmployee::where('emp_id',$id)->first();
        $previousMonth =  \Carbon\Carbon::now()->subMonth()->month;
        $previousYear =  \Carbon\Carbon::now()->subMonth()->year;
        $startOfMonth = \Carbon\Carbon::create($previousYear, $previousMonth, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $totalDaysInLastMonth = $startOfMonth->diffInDays($endOfMonth) + 1; // +1 to include the last day

        $report = HsEmployee::leftJoin('attendance_logs', 'hs_employees.attend_machine_id', '=', 'attendance_logs.attendance_machine_id')
        ->select(
            'hs_employees.emp_id as user_id',
            'hs_employees.first_name',
            DB::raw('SUM(attendance_logs.half_days) as total_half_days'),
            DB::raw('SUM(attendance_logs.penalty) as total_penalty'),
            DB::raw('SUM(attendance_logs.is_absent) as total_absents'),
            DB::raw('SUM(IF(attendance_logs.is_absent AND attendance_logs.allow_absent, 1, 0)) as total_absents_allowed'),
            // DB::raw("COUNT(CASE WHEN attendance_logs.late <> '' AND STR_TO_DATE(attendance_logs.late, '%H:%i') >= STR_TO_DATE('00:05', '%H:%i') THEN 1 END) as total_lates") // Count lates >= 00:05
            DB::raw("COUNT(CASE WHEN attendance_logs.late <> '' AND STR_TO_DATE(attendance_logs.late, '%H:%i') >= STR_TO_DATE('00:05', '%H:%i') AND attendance_logs.half_days != 1 THEN 1 END) as total_lates")
            )
            ->where('hs_employees.attend_machine_id', $userdetails->attend_machine_id) // Filter by specific machine ID
            ->whereMonth('attendance_logs.date', $previousMonth)
            ->whereYear('attendance_logs.date', $previousYear)
            ->groupBy('hs_employees.emp_id','hs_employees.first_name')
            ->get();
            
             // Calculate the total absents minus total days in last month for each item in the collection
        $report->each(function ($item) use ($totalDaysInLastMonth,$userdetails,$id) {
           // Calculate total leaves from half days
           
            $leave_from_half_days = floor($item->total_half_days / 3);
            
            $item->month_days=$totalDaysInLastMonth;
            $item->total_present_days = abs($totalDaysInLastMonth - $item->total_absents);
            $total_of_absents=abs($item->total_absents - $item->total_absents_allowed);
            
            // $item->total_pay_days = abs($totalDaysInLastMonth - $total_of_absents);
            // $extra=abs($item->total_absents - 2);
            // if($extra > 2){
            //     $item->extra_leaves=$extra;
            // }else{
            //     $item->extra_leaves=0;
            // }

            $empSal=EmployeeSalary::where('emp_id',$id)->first();
            $extra = max($item->total_absents - 2, 0);
            $item->extra_leaves = $extra;
            if($item->total_absents == 0){
                $item->balance_leaves=2;
            }else if($item->total_absents == 1){
                $item->balance_leaves = 1;
            }else if($item->total_absents >= 2){
                $item->balance_leaves=0;
            }
            // ----------------------------------from this------------------------------
            $annual_leaves=$userdetails->annual_leaves;
            $leaves_deduc=$annual_leaves - $total_of_absents;
            if($leaves_deduc >= 0){
                // $userdetails->decrement('annual_leaves', $total_of_absents);
                HsEmployee::where('emp_id', $id)->decrement('annual_leaves', $total_of_absents);
                $item->total_pay_days = $totalDaysInLastMonth;
                $item->total_leaves_deduc=0;
             }else if($leaves_deduc < 0){
                 $deduc=abs($leaves_deduc);
                 $item->total_pay_days = abs($totalDaysInLastMonth - $total_of_absents);
                // HsEmployee::where('emp_id',$id)->update([
                //     'annual_leaves' =>0
                // ]);
                // $userdetails->annual_leaves = 0;
                // $userdetails->save();
                // $per_day_sal= $empSal->basic_salary/$totalDaysInLastMonth;
                // $item->total_leaves_deduc=$per_day_sal * $deduc;

                $per_day_sal = $empSal->basic_salary / $totalDaysInLastMonth;
                $decimalPart = $per_day_sal - floor($per_day_sal);

                // Decide to round up or down inline
                $per_day_sal_rounded = $decimalPart >= 0.5 ? ceil($per_day_sal) : floor($per_day_sal);

                $item->total_leaves_deduc = $per_day_sal_rounded * $deduc;
                // ------------------------------------------to this-----------------------------------------
            }
        });
            return response()->json([
                'status' => 200,
                'data' =>$report,
                'data3'=> $userdetails->annual_leaves
            ]);
      
            
            // $currentMonth = \Carbon\Carbon::now()->month;
            // $currentYear = \Carbon\Carbon::now()->year;
        // HsEmployee::leftJoin('attendance_logs', 'hs_employees.attend_machine_id', '=', 'attendance_logs.attendance_machine_id')
        //     ->select(
        //         'hs_employees.emp_id as user_id',
        //         'hs_employees.first_name',
        //         DB::raw('SUM(attendance_logs.half_days) as total_half_days'),
        //         DB::raw('SUM(attendance_logs.penalty) as total_penalty'),
        //         DB::raw('SUM(attendance_logs.is_absent) as total_absents'),
        //         DB::raw('SUM(IF(attendance_logs.is_absent AND attendance_logs.allow_absent, 1, 0)) as total_absents_allowed')
        //     )
        //     ->whereMonth('attendance_logs.date', $currentMonth)
        //     ->whereYear('attendance_logs.date', $currentYear)
        //     ->groupBy('hs_employees.emp_id', 'hs_employees.first_name')
        //     ->get();


        // $dutyTime = '10:30';
        // $checkInTime = '10:45';

        // // Parse the times using Carbon
        // $dutyTimeCarbon = \Carbon\Carbon::createFromFormat('H:i', $dutyTime);
        // $checkInTimeCarbon = \Carbon\Carbon::createFromFormat('H:i', $checkInTime);

        // // Calculate the difference
        // if ($checkInTimeCarbon->greaterThan($dutyTimeCarbon)) {
        //     $exceededTime = $checkInTimeCarbon->diffInMinutes($dutyTimeCarbon);
        //     echo "Exceeded time: $exceededTime minutes";
        // } else {
        //     echo "No exceeded time";
        // }

        // $dutyTime = '10:30';
        // $checkInTime = '10:42';
        // $penaltyRate = 300; // 300 rupees
        // $intervalMinutes = 5; // 5 minutes

        // // Parse the times using Carbon
        // $dutyTimeCarbon = \Carbon\Carbon::createFromFormat('H:i', $dutyTime);
        // $checkInTimeCarbon = \Carbon\Carbon::createFromFormat('H:i', $checkInTime);

        // // Calculate the exceeded time
        // $exceededTime = 0;
        // if ($checkInTimeCarbon->greaterThan($dutyTimeCarbon)) {
        //     $exceededTime = $checkInTimeCarbon->diffInMinutes($dutyTimeCarbon);
        // }

        // // Calculate the penalty
        // $penalty = 0;
        // if ($exceededTime > 0) {
        //     // Determine the number of complete 5-minute intervals in the exceeded time
        //     $intervals = floor($exceededTime / $intervalMinutes);
        //     // Calculate the penalty
        //     $penalty = $intervals * $penaltyRate;
        // }

        // echo "Exceeded time: $exceededTime minutes\n";
        // echo "Penalty: $penalty rupees";
    }

    public function updateAtten(Request $request,$id){
        if($id != ""){
            $record=AttendanceLog::where('id',$id)->first();
            $offDutyTimeCarbon=\Carbon\Carbon::createFromFormat('H:i',$record->off_duty);
            if($request->check_out){
            $checkOutTimeCarbon = \Carbon\Carbon::createFromFormat('H:i', $request->check_out);
                  $earlyCheckoutTime = 0;
                        if ($checkOutTimeCarbon->lessThan($offDutyTimeCarbon)) {
                            $earlyCheckoutTime = $offDutyTimeCarbon->diffInMinutes($checkOutTimeCarbon);

                            if($earlyCheckoutTime >= 5){
                                AttendanceLog::where('id',$id)->update([
                                'check_in'=>$request->check_in,
                                'check_out'=>$request->check_out,
                                'late'=>$request->late,
                                'penalty'=>$request->penalty,
                                'half_days'=>1,
                                'is_holiday'=>$request->holiday,
                                'is_absent'=>$request->absent,
                                'justify_reason'=>$request->user_justify
                                     ]);
                            }
                        }else{
                            AttendanceLog::where('id',$id)->update([
                                'check_in'=>$request->check_in,
                                'check_out'=>$request->check_out,
                                'late'=>$request->late,
                                'penalty'=>$request->penalty,
                                'half_days'=>$request->halfday,
                                'is_holiday'=>$request->holiday,
                                'is_absent'=>$request->absent,
                                'justify_reason'=>$request->user_justify
                            ]);
                            
                            return response()->json([
                                'status' => 200,
                                'data' =>"message",
                            ]);
                        }
                    
            }else{
            return response()->json([
                    'status' => 403,
                    'message' =>"Check out time can't be NULL",
                ]);
            }
        }else{
            return response()->json([
                    'status' => 403,
                    'message' =>"ID should be provided",
                ]);
        }
        
    }
 private function transformTime($value)
    {
        // Check if value is a time and convert it
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('H:i');
        }
        return \Carbon\Carbon::parse($value)->format('H:i');
    }
    public function addLeave(){
        $year=\Carbon\Carbon::now()->year;
        $users = User::where('status', 1)->get();
        foreach ($users as $user) {
            AnnualLeave::create([
            ]);
        }
        return response()->json([
            "status"=>200,
            "data"=> $year
        ]);
    }

    public function getLeave(Request $request){
$currentYear = \Carbon\Carbon::now()->year;
$months = [
    'Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4,
    'May' => 5, 'Jun' => 6, 'Jul' => 7, 'Aug' => 8,
    'Sep' => 9, 'Oct' => 10, 'Nov' => 11, 'Dece' => 12
];

$data = AnnualLeave::with(['user'])
    ->applyFilters($request)
    ->where('year', $currentYear)
    ->get()
    ->map(function ($leave) use ($currentYear, $months) {

        // Fetch absents grouped by month for this user
        $absents = AttendanceLog::where('user_id', $leave->user_id)
            ->whereYear('date', $currentYear)
            ->where('allow_absent', false)
            ->where('is_absent', true)
            ->selectRaw('MONTH(date) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month'); // [1 => 3, 2 => 1, ...]

        $totalAbsents = 0;

        foreach ($months as $col => $monthNum) {
            $count = $absents->get($monthNum, 0);
            $leave->$col = $count;
            $totalAbsents += $count;
        }

        // Update leave stats based on absents
        $leave->leaves_taken    = $totalAbsents;
        $leave->remaining_leaves = max(0, $leave->total_leaves - $totalAbsents);

        return $leave;
    });


        // $data=AnnualLeave::with([
        //     'user'
        // ])
        // ->applyFilters($request)
        // ->get();
        
        return response()->json([
            'status'=>200,
            'data'=>$data
        ]);
        
    }

    public function addLeaveApp(Request $request){
    $day="";
    $singleDate="";
    $startDate="";
    $endDate="";
    $udata=User::where('id',auth()->id())->first();
    $name=$udata->name;
    if(isset($udata)){
        $day=$request->day;
        if($request->day === 1){
            if($request->singleDate != ""){
                $singleDate=$request->singleDate;
                if($request->leaveType === 1){
                    $emailBody="I would like to request sick leave for ". $request->singleDate." due to health-related reasons. I am seeking appropriate medical attention and will ensure full recovery before resuming duties.";
                    }else if($request->leaveType === 2){
                        $emailBody="I am requesting casual leave on ". $request->singleDate." to attend to personal matters. My work is up to date, and I have ensured that my absence will not disrupt any ongoing tasks.";
                        }else if($request->leaveType === 3){
                            $emailBody="I am requesting emergency leave for ". $request->singleDate." due to an unforeseen personal or family emergency requiring my immediate attention. I will keep my manager informed and resume work as soon as possible.";
                                }else if($request->leaveType === 4){
                                             return response()->json([
                                                 "status"=>403,
                                                    "message"=>"Not Applicable"
                                                    
                                                    ]); 
                                                    }else if($request->leaveType === 5){
                                                return response()->json([
                                                    "status"=>403,
                                                    "message"=>"Not Applicable"
                                                    
                                                    ]); 
                                                    
                                                    }else if($request->leaveType === 6){
                                                        $emailBody=$request->otherType;
                                                        }
                                                        }else{
                                                            return response()->json([
                                                                "status"=>200,
                                                                "message"=>"Date is required"
                                                                
                                                ]);
                                            }
                                            }else if($request->day === 2){
                                                if($request->dateRange != ""){
                                                    list($startDate, $endDate) = explode(' to ', $request->dateRange);
                                                    $startDate=$startDate;
                                                    $endDate=$endDate;
                                                    if($request->leaveType === 1){
                                                        $emailBody="I would like to formally request sick leave from ".$startDate." to ". $endDate." due to illness. I am under medical care and will focus on complete recovery during this period. A valid medical certificate will be submitted upon my return in accordance with company guidelines.";
                                                        }else if($request->leaveType === 2){
                                                    $emailBody="I would like to request casual leave from ".$startDate." to ". $endDate." for personal reasons. All assignments have been completed or delegated appropriately, ensuring smooth workflow continuity.";

                                                    }else if($request->leaveType === 3){
                                                        $emailBody="I am requesting emergency leave effective from ".$startDate." to ". $endDate." due to an unforeseen family or personal situation that requires my urgent presence. I will remain in communication with my supervisor and provide updates regarding my expected return as the situation evolves.";
                                                        }else if($request->leaveType === 4){
                                                            $emailBody="I am submitting a formal request for maternity leave starting from ".$startDate." to ". $endDate.", in accordance with company policy and applicable labor regulations. All required handover materials have been submitted, and I have briefed my manager to ensure a smooth transition of responsibilities during my absence.";
                                                            }else if($request->leaveType === 5){
                                                                $emailBody="I would like to apply for annual vacation from ".$startDate." to ". $endDate." for personal travel and rest. All pending tasks have been completed and I have briefed my manager to ensure a smooth transition of responsibilities during my absence. I will be available for urgent matters if required.";
                                                                }else if($request->leaveType === 6){
                                                                    $emailBody=$request->otherType;
                                                                }
                                            }else{
                                                return response()->json([
                                                    "status"=>403,
                                                    "message"=>"Date is required"

                                                    ]);
                                            }
                                            }
                                            }


    // return response()->json([
        //     "status"=>200,
    //     "data"=>$emailBody,
    //     "data2"=>$udata
    // ]);
    if($udata->branch_id == 1){
        $bemail="anum@hsconsultants.net";
    }else if($udata->branch_id == 2){
        $bemail="shahnaz@hsconsultants.net";
    }else if($udata->branch_id == 3 || $udata->id == 51){
        $bemail="sara@hsconsultants.net";
    }else if($udata->branch_id == 4){
        $bemail="jamil@hsconsultants.net";
    }else{
        $bemail="hs.mahakhan@gmail.com";
    }

    if($day == 1){
        $date=$singleDate;
    }else if($day == 2){
        $date=$startDate." to ".$endDate;
    }
    $data = [
        'id' => $udata->id,
        'email' => $udata->email,
        'name' => $udata->name." ".$udata->sur_name,
        'day'=>$day,
        'date'=>$date,
        'bemail'=>$bemail
            ];
                
    $token = base64_encode(json_encode($data));
    try {
        Mail::to($udata->email)->cc('hs.mahakhan@gmail.com')->send(new SubmitLeaveApp($name));
        Mail::to('humail@hsconsultants.net')->cc(['hasnain@hsconsultants.net',$bemail])->send(new SendLeaveApp($emailBody,$udata,$day,$startDate,$endDate,$singleDate,$token));
            return response()->json([
                "status"=>200,
                'message' => 'Emails sent successfully!'
                ]);
              
        Log::info("Leave Application Sent Successfully", [
            'applicant' => $udata->email,
            'branch_manager' => $bemail,
            'dates' => $startDate . ' to ' . $endDate
        ]);

    } catch (Exception $e) {
        
        Log::error("Leave System Mail Error", [
            'user' => $udata->email,
            'error' => $e->getMessage()
        ]);
        
        return response()->json(['message' => 'System error: Could not send email'], 500);
    }

    }
    
} 