<?php

namespace App\Imports;

use App\User;
use App\Leave;
use App\HsEmployee;
use App\Holiday;
use Carbon\Carbon;
use App\AttendanceLog;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
class AttendanceLogsImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 2;
    } 

    /**
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        try {
        $user = HsEmployee::select('emp_id','user_id','first_name','phone')->where('attend_machine_id',$row[1])->first();
        // Calculate the penalty and half days
        if(isset($user)){
            // $this->sendMessageForAbsent($row[11] , $user);
            // $this->sendMessageAbsentToHumail($row[11] , $user);
            $penalty = 0;
            $halfDays = 0;
            if($row[12] != true){
                if($row[7]){

                    $dutyTime = $this->transformTime($row[5]); // Assuming 'on_duty' is in 'H:i' format
                    $checkInTime = $this->transformTime($row[7]); // Assuming 'check_in' is in 'H:i' format
                    $checkOutTime = $this->transformTime($row[8]); // Assuming 'check_out' is in 'H:i' format
                    $offDutyTime = $this->transformTime($row[6]); // Assuming 'off_duty' is in 'H:i' format
                    
                    $penaltyRate = 50; // 300 rupees
                    $intervalMinutes = 5; // 5 minutes
                    
                    // Parse the times using Carbon
                    $dutyTimeCarbon = Carbon::createFromFormat('H:i', $dutyTime);
                    $checkInTimeCarbon = Carbon::createFromFormat('H:i', $checkInTime);
                    $checkOutTimeCarbon = Carbon::createFromFormat('H:i', $checkOutTime);
                    $offDutyTimeCarbon = Carbon::createFromFormat('H:i', $offDutyTime);


                    // Calculate the exceeded time
                    $exceededTime = 0;
                    if ($checkInTimeCarbon->greaterThan($dutyTimeCarbon)) {
                        $exceededTime = $checkInTimeCarbon->diffInMinutes($dutyTimeCarbon);
                    }
                    $earlyCheckoutTime = 0;
                    if($checkOutTime){
                        if ($checkOutTimeCarbon->lessThan($offDutyTimeCarbon)) {
                            $earlyCheckoutTime = $offDutyTimeCarbon->diffInMinutes($checkOutTimeCarbon);
                        }
                    }
                    if ($exceededTime > 0) {
                        if ($exceededTime >= 120 ) {
                            $halfDays = 1;
                        }else if ($earlyCheckoutTime != 0 && $earlyCheckoutTime >= 120) {
                            $halfDays = 1;
                        }
                        else if ($exceededTime >= 5 && $row[17] != true) {
                            // Determine the number of complete 5-minute intervals in the exceeded time
                            $intervals = floor($exceededTime / $intervalMinutes);
                            // Calculate the penalty
                            $penalty = $intervals * $penaltyRate;
                        //     $this->sendMessageForLate($row[9], $user);
                        //     $this->sendMessageLateToHumail($row[9], $user);
                        }
                    }
                }
            }
            // // Check if the user is absent
            // if ($row[11]) {
            //     $allow_absent=$row[16] == true ? 1 : 0;
            //     // $this->sendMessageForAbsent($row[11] , $user);
            //     if($allow_absent != 1){
            //         $this->handleAbsent( $user->user_id,$allow_absent);
            //     }
            // }
            
            // $this->isHoliday($row[2]);
            
            
            return new AttendanceLog([
                'attendance_machine_id' => $row[1] ? $row[1] : 0,
                'user_id' => $user != null ? $user->user_id : null,
                'name' =>  $row[2],
                'date' => $this->transformDate($row[3]),
                'check_in' => $row[7] ? $this->transformTime($row[7]) : "",
                'check_out' => $row[8] ? $this->transformTime($row[8]) : "",
                'late' => $row[9] ? $this->transformTime($row[9]) : "",
                'penalty' => $penalty,
                'half_days' => $halfDays,
                'allow_absent'=>$row[16] == true ? 1 : 0,
                'is_absent' => $row[11] == true ? 1 : 0,
                'day' => $row[14],
                'work_time' => $row[13],
                'is_holiday' => $row[12] == true ? 1 : 0,
                'holiday'=>$this->isHoliday($this->transformDate($row[3])),
                'on_duty'=>$this->transformTime($row[5]),
                'off_duty'=>$this->transformTime($row[6]),
                'clock-in/out_time'=> $row[15] ? $row[15] : "",
                'allow_late/early'=>$row[17] == true ? 1 : 0,
                'justify_reason'=>$row[18] ? $row[18] : "",
            ]);
        }
    } catch (\Exception $e) {
        // Handle the exception as needed
        \Log::error('Import error: ' . $e->getMessage());
        return null;
    }
    }

    public function sendMessageLateToHumail($isLate, $user){

        if($isLate != ''){
            $message = 'Staff '.$user->first_name.', is late today. Regards, HR Department HS Consultants Pvt Ltd';
            $userTo1 = '923332284119';
            $userTo2 = '923022751104';
            // $userTo2 = '923022751104';

            sendMessage($userTo1, $message);
            sendMessage($userTo2, $message);
            // Mail::raw('Staff '.$user->name.', is late today. Regards, HR Department HS Consultants Pvt Ltd', function ($message) {
            //     $message->from('contact@hsconsultants.net', 'Late User Today');
            //     // $message->to('nomanmeo@gmail.com');
            //     $message->to('hasnain@hsconsultants.net');
                
            //     $message->subject('Late User Today');
            // });
        }
    }

    public function sendMessageAbsentToHumail($isAbsent, $user){

        if($isAbsent == true){
            $message = 'Staff '.$user->first_name.', is absent today. Regards, HR Department HS Consultants Pvt Ltd';
            $userTo1 = '923332284119';
            $userTo2 = '923022751104';
            sendMessage($userTo1, $message);
            sendMessage($userTo2, $message);
            // Mail::raw('Staff '.$user->name.', is absent today. Regards, HR Department HS Consultants Pvt Ltd', function ($message) {
            //     $message->from('contact@hsconsultants.net', 'User Absent Today');
            //     // $message->to('nomanmeo@gmail.com');
            //     $message->to('hasnain@hsconsultants.net');
            //     $message->subject('User Absent Today');
            // });
        }
    }

    public function sendMessageForLate($isLate, $user){

        if($isLate != ''){
            $message = "Dear ".$user->first_name.", You're marked as late for work today. Please ensure better time management to avoid lateness in the future. Regards, HR Department HS Consultants Pvt Ltd";
            $user_number = substr($user->phone, 1);
            $user_to = '92'.$user_number;
            // $user_to='923022751104';
            sendMessage($user_to,$message);
        }
    }

    public function sendMessageForAbsent($isAbsent, $user){

        if($isAbsent == true){
            $message = "Dear ".$user->first_name.", You have been marked as absent today. If there is any reason for your absence that hasn't been communicated, please let us know at your earliest convenience. Regards, HR Department HS Consultants Pvt Ltd";
            $user_number = substr($user->phone, 1);
            $user_to = '92'.$user_number;
            // $user_to='923022751104';
            sendMessage($user_to,$message);
        }
    }

    public function isHoliday($date) 
    
    {
        return $this->checkHoliday($date);
    }

    public function checkHoliday($date)
    {
        if (date('l', strtotime($date)) == 'Sunday') {
            return 'Sunday';
        } else {
            // $receivedDate = date('Y-m-d', strtotime($date));

            $holidays = Holiday::get()->toArray();

            foreach ($holidays as $holiday) {
                if ($date == $holiday['date']) {
                    return $holiday['description'];
                }
            }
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

    private function transformDate($value)
    {
        // Check if value is a date and convert it
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }
        return \Carbon\Carbon::parse($value)->format('Y-m-d');
    }

    private function handleAbsent($userId, $absentAllow)
    {
        if (!$absentAllow) {
            $leave = Leave::where('id', $userId)->where('remaining_leaves', '>', 0)->first();
            if ($leave) {
                $leave->decrement('remaining_leaves', 1);
            }
        }
    }
}
