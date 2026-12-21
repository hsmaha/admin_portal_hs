<?php

namespace App\Imports;

use App\CallLead;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CallCenterLeadsImport  implements ToModel, WithHeadingRow
{
    public $eventId;
    public function __construct($eventId){

        $this->eventId = $eventId;
    }
    public function startRow(): int
    {
        return 2;
    }


    /**
    * @param Collection $collection
    */
    public function model(array $row)
    {
        // check if mobile number or email is already exists
        $mobile = $row['mobile'];
        $email = $row['email'];
        $enquiry = CallLead::where('mobile_number', $mobile)->orWhere('email', $email)->first();
        if($enquiry){
            return;
        }
        $enqiry = new CallLead();
        $enqiry->first_name = $row['first_name'];
        $enqiry->last_name = $row['last_name'];
        $enqiry->email = $row['email'];
        if($this->eventId){
            $enqiry->event_id = $this->eventId;
        }
        $enqiry->mobile_number = $row['mobile'];
        $enqiry->counselling_mode = $row['counselling_mode'];
        $enqiry->last_qualification = $row['last_education'];
        $enqiry->social_source = 'facebook';
        if($row['region'] == 'other'){
            $enqiry->province_id = 5;
        }
        elseif($row['region'] == 'karachi' || $row['region'] == 'Karachi'){
            $enqiry->province_id = 3;
        }
        elseif($row['region'] == 'lahore' || $row['region'] == 'Lahore'){
            $enqiry->province_id = 2;
        }
        elseif($row['region'] == 'islamabad' || $row['region'] == 'Islamabad'){
            $enqiry->province_id = 1;
        }else{
            $enqiry->province_id = 5;
        }
        if($row['preferred_study_level'] == 'diploma_'){
            $enqiry->program = 'Diploma';
        }
        elseif($row['preferred_study_level'] == 'bachelors'){
            $enqiry->program = "Bachelor's";
        }
        elseif($row['preferred_study_level'] == '_masters'){
            $enqiry->program = "Master's";
        }
        elseif($row['preferred_study_level'] == 'pre_masters_'){
            $enqiry->program = "Pre Master's'";
        }
        $enqiry->save();
    }
}
