<?php

namespace App\Http\Controllers\Admin;

use Image;
use Storage;
use App\User;
use App\Province;
use App\AgentEmail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Http\Resources\UsersResource;
use App\Imports\AttendanceLogsImport;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Mail;


class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $users = User::with('roles')
        ->where('status', $request->status)
        ->latest()
        ->get();

        return new UsersResource($users);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->except(['avatar', 'province_id']);

        if ($request->image_change == true) {
            $imageName = $this->uploadPhoto($request);
            $data = array_merge($data, ['avatar' => $imageName]);
        }

        $data['province_id'] = implode(',', $request->all()['province_id']);
        $user = User::create($data);
        $roles = $request->input('roles') ? $request->input('roles') : [];
        $user->assignRole($roles['name']);

        return response()->json(['status' => true, 'message' => 'User successfully saved.']);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        $user->load('roles');
        $user = array_merge($user->toArray(), ['permissions' => $user->getAllPermissions()]);

        return new UserResource($user);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        $user->load('roles');

        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        // dd($request->all());
        $data = $request->except(['avatar', 'province_id']);
        if ($request->image_change == true) {
            $imageName = $this->uploadPhoto($request, $user);
            $data = array_merge($data, ['avatar' => $imageName]);
        }

        $implodeProvince = implode(',', $request->all()['province_id']);
        $provinceIds = rtrim($implodeProvince, ',');
        array_merge($data, ['province_id' => $provinceIds]);
        $user->update($data);
        $roles = $request->input('roles') ? $request->input('roles') : [];
        if (isset($roles[0])) {
            $user->syncRoles($roles[0]['name']);
        } else {
            $user->syncRoles($roles['name']);
        }

        return response()->json(['status' => true, 'message' => 'User successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json(['status' => true, 'message' => 'User successfully deleted.']);
    }

    public function uploadPhoto(Request $request, $user = false)
    {
        $image = $request->avatar;
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace('data:image/jpg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = str_random(10).'.'.'jpg';
        $photo = Image::make(base64_decode($image))->encode();
        Storage::disk('public')->put('admin/'.$imageName, $photo);
        if ($user != null) {
            Storage::disk('public')->delete('admin/'.$user->avatar);
        }

        return $imageName;
    }

    public function getProvinces()
    {
        return Province::all();
    }

    public function counselors(Request $request)
    {
        $counselors = User::Query()
        ->select(['id','name','sur_name','email','status'])
        // ->where(['status' => 1])
        ->when($request->region, function ($query, $region) {
            if (str_contains($region, ',', )) {
                $regions = explode(',', $region);
            } else {
                $regions = [$region];
            }
            $query->whereIn('province_id', $regions);
        })
        
        ->with('roles:id,name')
        ->get();
        return new UsersResource($counselors);
    }

    public function activeUsers(){

        $users = User::query()
        ->select(['id','avatar','name','sur_name','status'])
        ->where('status', 1)
        ->orderBy('status', 'desc')
        ->get();

        return new UsersResource($users);
    }

    public function userget($id){
        $getuser=User::where('id',$id)->first();
        return response()->json([
            'status'=>200,
            'data'=>$getuser

        ]);
    }
    public function timez(Request $request){
    //     $user = [
    //         'data' => "user->pidm",
    //         'password' => "user->password"
    //  ];
        // Mail::to([
        //     'hs.mahakhan@gmail.com'
        //         // 'mshoaibdev@gmail.com',
        //         // 'contact@hsconsultants.net',
        //     ])->send('login_notification',$);
    //     $user = User::where('email', $request->email)->first()->toArray();
    //     Mail::send('emails.login_notification',$user,function($msg) use ($user){
    //         $msg->to('hs.mahakhan@gmail.com'); // change this upon finishing
    // $msg->subject("login confirmation");
    //     });
    // Mail::raw('This is the content of mail body', function ($message) {
    //     $message->from('contact@hsconsultants.net', 'Social Team');
    //     $message->to('hs.mahakhan@gmail.com');
    //     $message->subject('App - Forget Password');
    // });
    //     $time=\Carbon\Carbon::now()->toTimeString(); 
    //    $t1=date_parse($time);
    //    $t2=date_parse("20:00:00");
    //    $t3=date_parse("09:00:00");
    //     $final=\Carbon\Carbon::now()->toDateTimeString();
    //     $final1=\Carbon\Carbon::parse('20:00:00')->toDateTimeString();
    //     $final2=\Carbon\Carbon::parse('09:00:00')->toDateTimeString();
        // $f=now()->toDateTimeString();
        // $f1=toDateTimeString();
        // $f2=toDateTimeString();

        $time=\Carbon\Carbon::now()->startOfMonth()->subMonth()->toDateString();
        // if($final>=$final1){
        //     $message="late hours login";
        // }else if($final<=$final2){ 
        //     $message="late hours login";
        // }else{
        //     $message=" hours login";
        // }
        // if(whereMonth('29/01/')){

        // }
        $date1=\Carbon\Carbon::createFromFormat('d/m/Y', '29/01/2023')->format('Y-m-d');
        $date2=\Carbon\Carbon::createFromFormat('d/m/Y', '15/01/2023')->format('Y-m-d');
        $d1=\Carbon\Carbon::parse($date1);
        $d2=\Carbon\Carbon::parse($date2);
        // $com=whereMonth('29/01/2023','15/01/2023');
        $com=$d1->diffInMonths($d2);
        return response()->json([
            'status'=>200,
            "carbon"=>$time,
            // 'time'=>$time." ".$final2." ".$final1." ".$final,
            'message'=> $com
        ]);
    }

    public function getCounselorList(){
        $userGet=User::select('id', 'name','city','is_assigned','branch_id','province_id')->where('status',1)->get();
        return response()->json([
            'status'=>200,
            "data"=>$userGet,
        ]);
    }
    
    public function updateAsignCounselor($id, Request $request){

        if($id != ""){
            if($request->city != ""){
                if($request->city == 3){
                    // $updateUser=User::where('id',$id)->update([
                    //     'is_assigned'=>1
                    // ]);
                    // if($updateUser == 1){ 
                    //     // $usersWithStatusZero = User::where('is_assigned', 0)
                    //     //     ->whereIn('id', [16,50,53,58,65])
                    //     //     // ->whereNotIn('id', [11,14,16,26,30,31,34,38,50,53,54,57,58,63,65,67,68])
                    //     //     ->where('city', 'like', '%rachi')
                    //     //     ->where('status', 1)
                    //     //     ->doesntExist();
                    //     $userIds=[61,70];
                    //     $allAssigned = User::where('is_assigned', 1)
                    //                     ->whereIn('id', $userIds)
                    //                     ->count() === count($userIds);
                
                    //         if($allAssigned) {
                    //             $updateallUser=User::where('city', 'like', '%rachi%')
                    //             ->where('status', 1)->where('branch_id','like','%3%')->update([
                    //                 'is_assigned'=>0
                    //             ]);
                    //             if($updateallUser > 1){
                    //                   return response()->json([
                    //                     'status'=>200,
                    //                     "message"=>'Updated Successfully',
                    //                     "hint"=>"condition matched"
                    //                   ]);
                    //              }else{
                    //                return response()->json([
                    //                  'status'=>403,
                    //                   "message"=>'Update All users Fail',
                    //                    "hint"=>"condition matched",
                    //                    "hint2"=>$updateallUser." ".$request->city." ".$allAssigned
                    //                  ]);
                    //              }
                                  
                    //         }else{
                    //               return response()->json([
                    //                 'status'=>200,
                    //                 "message"=>'Updated Successfully',
                    //                 "hint"=>"condition not matched some remain karachi",
                    //                 "hint2"=>$allAssigned." ".$request->city
                    //               ]);
                    //           }
                    // }
                     return response()->json([
                                        'status'=>200,
                                        "message"=>'Updated Successfully',
                                        "hint"=>"condition matched"
                                      ]);
                } if($request->city == 4){
                    $updateUser=User::where('id',$id)->update([
                        'is_assigned'=>1
                    ]);
                    if($updateUser == 1){
                        // $usersWithStatusZero = User::where('is_assigned', 0)
                        //     ->whereNotIn('id', [14,26,54])
                        //     // ->whereNotIn('id', [11,14,16,26,30,31,34,38,50,53,54,57,58,63,65,67,68])
                        //     ->where('city', 'like', '%rachi')
                        //     ->where('status', 1)
                        //     ->doesntExist();

                        $userIds=[71,72];
                        $allAssigned = User::where('is_assigned', 1)
                                        ->whereIn('id', $userIds)
                                        ->count() === count($userIds);
                
                            if ($allAssigned) {
                                $updateallUser=User::where('city', 'like', '%rachi%')
                                ->where('status', 1)->where('branch_id','like','%4%')->update([
                                    'is_assigned'=>0
                                ]);
                                if($updateallUser > 1){
                                      return response()->json([
                                        'status'=>200,
                                        "message"=>'Updated Successfully',
                                        "hint"=>"condition matched"
                                       ]);
                                 }else{
                                   return response()->json([
                                     'status'=>403,
                                      "message"=>'Update All users Fail',
                                       "hint"=>"condition matched",
                                       "hint2"=>$updateallUser
                                     ]);
                                 }
                                  
                            }else{
                                  return response()->json([
                                    'status'=>200,
                                    "message"=>'Updated Successfully',
                                    // "hint"=>"condition not matched some remain karachi",
                                    "mess"=>"gulshan update"
                                    // "hint2"=>$allAssigned
                                  ]);
                              }
                    }
                }
                else if($request->city == 2){
                    return response()->json([
                        'status'=>200,
                        "message"=>'Updated Successfully',
                        "hint"=>"condition matched"
                      ]);
                    // 56,
                    //  $updateUser=User::where('id',$id)->update([
                    //     'is_assigned'=>1
                    // ]);
                    // if($updateUser == 1){
                    //     // $usersWithStatusZero = User::where('is_assigned', 0)
                    //     //     ->whereNotIn('id',[23,56,69])
                    //     //     ->where('city', 'like', '%ahore')
                    //     //     ->where('status', 1)
                    //     //     ->doesntExist();
                    //     $userIds=[49];
                    //     $allAssigned =  User::where('is_assigned', 1)
                    //     ->whereIn('id', $userIds)
                    //     ->count() === count($userIds);
                        
                    //         if ($allAssigned) {
                    //             $updateallUser=User::where('city', 'like', '%ahore%')
                    //             ->where('status', 1)->update([
                    //                 'is_assigned'=>0
                    //             ]);
                    //             if($updateallUser > 1){
                    //                   return response()->json([
                    //                     'status'=>200,
                    //                     "message"=>'Updated Successfully',
                    //                     "hint"=>"condition matched"
                    //                   ]);
                    //              }else{
                    //                return response()->json([
                    //                  'status'=>403,
                    //                   "message"=>'Update All users Fail',
                    //                    "hint"=>"condition matched",
                    //                    "hint2"=>$updateallUser
                    //                  ]);
                    //              }
                                 
                    //         }else{
                    //               return response()->json([
                    //                 'status'=>200,
                    //                 "message"=>'Updated Successfully',
                    //                 "hint"=>"condition not matched some remain lahore"
                    //               ]);
                    //           }
                    // }

                }else if($request->city == 1){
                    return response()->json([
                        'status'=>200,
                        "message"=>'Updated Successfully',
                        "hint"=>"condition matched"
                      ]);
                    //   $updateUser=User::where('id',$id)->update([
                    //     'is_assigned'=>1
                    // ]);
                    // if($updateUser == 1){
                    //     // $usersWithStatusZero = User::where('is_assigned', 0)
                    //     //     ->where('city', 'like', '%pindi')
                    //     //     ->where('status', 1)
                    //     //     ->doesntExist();
                    //         $userIds=[43,46];
                    //         $allAssigned =  User::where('is_assigned', 1)
                    //         ->whereIn('id', $userIds)
                    //         ->count() === count($userIds);
                    //         if ($allAssigned) {
                    //             $updateallUser=User::where('city', 'like', '%pindi%')
                    //             ->where('status', 1)->update([
                    //                 'is_assigned'=>0
                    //             ]);
                    //             if($updateallUser > 1){
                    //                   return response()->json([
                    //                     'status'=>200,
                    //                     "message"=>'Updated Successfully',
                    //                     "hint"=>"condition matched"
                    //                   ]);
                    //              }else{
                    //                return response()->json([
                    //                  'status'=>403,
                    //                   "message"=>'Update All users Fail',
                    //                    "hint"=>"condition matched",
                    //                    "hint2"=>$updateallUser
                    //                  ]);
                    //              }
                                 
                    //         }else{
                    //               return response()->json([
                    //                 'status'=>200,
                    //                 "message"=>'Updated Successfully',
                    //                 "hint"=>"condition not matched some remain isl"
                    //               ]);
                    //           }
                    // }
                }else {
                    return response()->json([
                        'status'=>403,
                         "message"=>'Update Failed',
                          "hint"=>"city fail",
                        ]);
                }
            }else{
                return response()->json([
                   'status'=>403,
                   "message"=>'City should be provided',
                ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                "message"=>'ID should be provided',
             ]);
        }
        // $updateUser=User::where('id',$id)->update([
        //     'is_assigned'=>1
        // ]);

        // if($updateUser == 1){
        //     $usersWithStatusZero = User::where('is_assigned', 0)
        //     ->whereNotIn('id', [11,26,30,31,34,50,51,53,54,56,57,58,65,68])
        //     ->where('status', 1)
        //     ->doesntExist();

        //     if ($usersWithStatusZero) {
        //         $updateallUser=User::query()->update([
        //             'is_assigned'=>0
        //         ]);
        //         if($updateallUser == 1){
        //             return response()->json([
        //                 'status'=>200,
        //                 "message"=>'Updated Successfully',
        //                 "hint"=>"condition matched"
        //             ]);
        //         }else{
        //             return response()->json([
        //                 'status'=>403,
        //                 "message"=>'Update All users Fail',
        //                 "hint"=>"condition matched",
        //                 "hint2"=>$updateallUser
        //             ]);
        //         }
        //     } else {
        //         return response()->json([
        //             'status'=>200,
        //             "message"=>'Updated Successfully',
        //             "hint"=>"condition not matched"
        //         ]);
        //     }
            
        // }else{
        //     return response()->json([
        //         'status'=>403,
        //         "message"=>'Something went wrong',
        //     ]);
        // }
    }
    
}
