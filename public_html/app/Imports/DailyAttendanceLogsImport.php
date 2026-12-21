<?php

namespace App\Imports;

use App\User;
use App\Holiday;
use Carbon\Carbon;
use App\DailyAttendance;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Illuminate\Support\Facades\Mail;
class DailyAttendanceLogsImport implements ToModel, WithStartRow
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
        $user = User::select('id','name','hs_mobile')->where('attendance_machine_id', $row[0])->first();
        if(!empty($user)){
            $this->sendMessageForLate($row[5], $user);
            $this->sendMessageLateToHumail($row[5] , $user);
            $this->sendMessageForAbsent($row[7] , $user);
            $this->sendMessageAbsentToHumail($row[7] , $user);
        }
        return new DailyAttendance([
            'attendance_machine_id' => $row[0],
            'user_id' => $user != null ? $user->id : null,
            'name' =>  $row[1],
            'date' => Carbon::createFromFormat('m/d/Y', $row[2])->format('Y-m-d'),
            'check_in' => $row[3],
            'late' => $row[5],
            'early' => $row[6],
            'is_absent' => $row[7] == true ? 1 : 0,
            'day' => $row[9],
            'is_holiday' => $this->isHoliday($row[2]),
        ]);
    }

    public function sendMessageLateToHumail($isLate, $user){

        if($isLate != ''){
            $message = 'Staff '.$user->name.', is late today. Regards, HR Department HS Consultants Pvt Ltd';
            $userTo1 = 923332284119;
            $userTo2 = 923332491993;
            sendMessage($userTo1, $message);
            sendMessage($userTo2, $message);
            Mail::raw('Staff '.$user->name.', is late today. Regards, HR Department HS Consultants Pvt Ltd', function ($message) {
                $message->from('contact@hsconsultants.net', 'Late User Today');
                // $message->to('nomanmeo@gmail.com');
                $message->to('hasnain@hsconsultants.net');
                
                $message->subject('Late User Today');
            });
        }
    }

    public function sendMessageAbsentToHumail($isAbsent, $user){

        if($isAbsent){
            $message = 'Staff '.$user->name.', is absent today. Regards, HR Department HS Consultants Pvt Ltd';
            $userTo1 = 923332284119;
            $userTo2 = 923332491993;
            sendMessage($userTo1, $message);
            sendMessage($userTo2, $message);
            Mail::raw('Staff '.$user->name.', is absent today. Regards, HR Department HS Consultants Pvt Ltd', function ($message) {
                $message->from('contact@hsconsultants.net', 'User Absent Today');
                // $message->to('nomanmeo@gmail.com');
                $message->to('hasnain@hsconsultants.net');
                $message->subject('User Absent Today');
            });
        }
    }

    public function sendMessageForLate($isLate, $user){

        if($isLate != ''){
            $message = 'Dear '.$user->name.', We regret to note that you are late today. Please avoid more lates so it does not affect your monthly salary. Note: Please ignore this message if this is an official late. Regards, HR Department HS Consultants Pvt Ltd';
            $user_number = substr($user->hs_mobile, 1);
            $user_to = '92'.$user_number;
            sendMessage($user_to, $message);
        }
    }

    public function sendMessageForAbsent($isAbsent, $user){

        if($isAbsent){
            $message = 'Dear '.$user->name.', We regret to note that you are absent from work today. Please avoid more leave so it does not affect your monthly salary. Note: Please ignore this message if this is an official leave. Regards, HR Department HS Consultants Pvt Ltd';
            $user_number = substr($user->hs_mobile, 1);
            $user_to = '92'.$user_number;
            sendMessage($user_to, $message);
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
            $receivedDate = date('Y-m-d', strtotime($date));

            $holidays = Holiday::get()->toArray();

            foreach ($holidays as $holiday) {
                if ($receivedDate == $holiday['date']) {
                    return $holiday['description'];
                }
            }
        }
    }
}
