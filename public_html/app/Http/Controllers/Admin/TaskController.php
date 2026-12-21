<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Task;
use Illuminate\Support\Facades\Validator;


class TaskController extends Controller
{
    //
    public function addtask(Request $request){
        if($request->counselor != ""){
            if($request->nav != ""){
                if($request->task_desc != ""){
                    if($request->priority != ""){
                        if($request->status != ""){
                            Task::create([
                                'counselor'=>$request->counselor,
                                'navigation'=>$request->nav,
                                'task_desc'=>$request->task_desc,
                                'priority'=>$request->priority,
                                'status'=>$request->status
                            ]);
                            return response()->json([
                                "status"=>200,
                                "message"=>'succesfully added'
                            ]);
                        }else{
                            return response()->json([
                                "status"=>403,
                                "message"=>"Status should be provided"
                            ]);
                        }
                    }else{
                        return response()->json([
                            "status"=>403,
                            "message"=>'Priority should be provided'
                        ]);
                    }
                }else{
                    return response()->json([
                        "status"=>403,
                        "message"=>'Task description should be provided'
                    ]);
                }
            }else{
                return response()->json([
                    "status"=>403,
                    "message"=>'Please select any navigation'
                ]);
            }
        }else{
            return response()->json([
                "status"=>403,
                "message"=>'Please select any counselor'
            ]);
        }
       
    }
    public function gettasks($status){
        $tasks=Task::where('completion_status',$status)
            ->get();
        if(isset($tasks)){
            return response()->json([
                'status'=>200,
                'data'=>$tasks
            ]);
        }else{ 
            return response()->json([
                'status'=>403,
                'message'=>"Data Empty"
            ]);
        }
    }
    public function updatetask($id){
            Task::where('task_id',$id)->update([
                'completion_status' => 1,
                'status'=>"Completed"
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Updated successfully"
            ]);
    }
    public function viewtask($id){
        $task=Task::where('task_id',$id)->get();
        return response()->json([
            'status'=> 200,
            'data'=>$task
        ]);
    }
}
