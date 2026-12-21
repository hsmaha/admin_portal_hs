<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enquiry;
use App\CounselorWhatsappLead;
use Illuminate\Support\Facades\Mail;

class LeadsController extends Controller
{
    public function counselorWhatsappLeads(Request $request){
    //   $data=CounselorWhatsappLead::get();

       $perPage = $request->input('per_page', 50);
            $baseQuery = CounselorWhatsappLead::with([
                'branch',
                'province',
                'user:id,name',
            ])->applyFilters($request);

            // Clone for counts (no pagination here)
            $countsQuery = (clone $baseQuery);

            // Get counts for each type
            $typeCounts = $countsQuery
                ->selectRaw("type, COUNT(*) as count")
                ->groupBy('type')
                ->pluck('count', 'type');

            // Get total filtered records (before pagination)
            $totalFiltered = (clone $baseQuery)->count();

            // Now paginate
            $whatsapp_leads = $baseQuery->latest()->paginate($perPage);

            // Attach extra meta info to response
            return response()->json([
                'data' => $whatsapp_leads->items(),
                'meta' => [
                    'current_page' => $whatsapp_leads->currentPage(),
                    'last_page' => $whatsapp_leads->lastPage(),
                    'per_page' => $whatsapp_leads->perPage(),
                    'total_paginated' => $whatsapp_leads->total(),
                    'total_filtered' => $totalFiltered,
                    'type_counts' => $typeCounts,
                ],
            ]);
        return response()->json([
            "status"=>200,
            "message"=>"Counselor Whatsapp Leads",
            "data"=>$data
        ]);
    }

    public function addCounselorWhatsappLead(Request $request){
        
        $user = $request->user;
        $form = $request->form;
        $phone=CounselorWhatsappLead::where('mobile_number',$form['mobile_number'])->first();
        if($phone){
            return response()->json([
                "status"=>400,
                "message"=>"Record already exists",
                "data"=>$request->all()
            ]);
        }else{
        if($form['email'] != ""){
            $email=CounselorWhatsappLead::where('email',$form['email'])->first();
            if($email){
                return response()->json([
                    "status"=>400,
                    "message"=>"Record already exists",
                    "data"=>$request->all()
                ]);
            }else{
                CounselorWhatsappLead::create([
                    'first_name'=> $form['first_name'],
                    'last_name'=> $form['last_name'],
                    'email'=> $form['email'],
                    'mobile_number'=> $form['mobile_number'],
                    'last_qualification'=> $form['last_qualification'],
                    'study_destination'=> $form['study_destination'],
                    "user_id"=> $user['id'],
                    "province_id"=> is_array($user['region']) ? implode(',', $user['region']) : $user['region'],
                    "branch_id"=> $user['branch'],
                    'social_source'=> $form['social_source'],
                    'type'=> $form['leadtype'],
                    'descrp'=> $form['description'],
                ]);

                 return response()->json([
                    "status"=>200,
                    "message"=>"Added Successfully",
                    "data"=>$request->all()
                ]);
            }
        }else{
           
            CounselorWhatsappLead::create([
                'first_name'=> $form['first_name'],
                'last_name'=> $form['last_name'],
                'email'=> "",
                'mobile_number'=> $form['mobile_number'],
                'last_qualification'=> $form['last_qualification'],
                'study_destination'=> $form['study_destination'],
                'user_id'=> $user['id'],
                'province_id'=> is_array($user['region']) ? implode(',', $user['region']) : $user['region'],
                'branch_id'=> $user['branch'],
                'social_source'=> $form['social_source'],
                'type'=> $form['leadtype'],
                'descrp'=> $form['description'],
            ]);
            return response()->json([
                "status"=>200,
                "message"=>"Added Successfully",
                "data"=>$request->all()
            ]);  
            }
        }
    
    }        

    public function updateRecord(Request $request){
        $form = $request->form;
        $record = CounselorWhatsappLead::where('wl_id', $request->id)->first();
        if(!$record){
            return response()->json([
                "status"=>404,
                "message"=>"Record not found",
                "data"=>$request->all()
            ]);
        }
        $record->update([
            'first_name'=> $form['first_name'],
            'last_name'=> $form['last_name'],
            'email'=> $form['email'],
            'mobile_number'=> $form['mobile_number'],
            'last_qualification'=> $form['last_qualification'],
            'study_destination'=> $form['study_destination'],
            'user_id'=> $form['user_id'],
            'province_id'=> is_array($form['province_id']) ? implode(',', $form['province_id']) : $form['province_id'],
            'branch_id'=> $form['branch_id'],
            'social_source'=> $form['social_source'],
            'type'=> $form['leadtype'],
            'descrp'=> $form['description'],
        ]);

        return response()->json([
            "status"=>200,
            "message"=>"Record updated successfully",
            // "data"=>$request->all()
        ]);
    }
}