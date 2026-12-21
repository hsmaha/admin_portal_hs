<?php

namespace App\Http\Controllers\Admin;

use App\User;
use Illuminate\Http\Request;
use App\Mail\LoginNotification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $validator = $this->validate($request, [
            'email' => 'required|string',
            'password' => 'required|string',
        ]);
        $user = User::where('email', $request->email)->first();
        $mailuser = User::where('email', $request->email)->first()->toArray();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'The provided credentials are incorrect.'], 403);
        }

        if ($user->isUserDeActive()) {
            return response()->json([
                'message' => 'Account is deactivated, Please contact admin for further assistance.',
            ], 403);
        }

        // check current time is between start and end time


        // if(!in_array($user->email, ['mshoaibdev@gmail.com'])){
        //     if ($user->isTimeBetween(date('H:i:s', strtotime('20:00')), date('H:i:s', strtotime('09:00')))) {
        //         Mail::to(['contact@hsconsultants.net','contact@hsconsultants.net','humail@hsconsultants.net'])->send(new LoginNotification($user));
        //     }
        // }


        $token = $user->createToken('AppToken')->plainTextToken;
        $roles = $user->getRoleNames();
        // $permissions = $user->getAllPermissions()->pluck('name');
        $permissions = $user->getAllPermissions()->pluck('name');
        $users = $this->users($user, $roles);

        $userData = [
            'id' => $user->id,
            'region' => $user->province_id,
            'branch' =>$user->branch_id,
            'name' => $user->name, 
            'avatar' => $user->avatar,
            'manager_id'=>$user->branch_manager_id
        ];

        // $currenttime=\Carbon\Carbon::now()->toDateTimeString();
        // $shiftoff=\Carbon\Carbon::parse('15:00:00')->toDateTimeString();
        // $shifton=\Carbon\Carbon::parse('09:00:00')->toDateTimeString();
        // if($currenttime>=$shiftoff){
        //     Mail::send('emails.login_notification',$mailuser,function($msg) use ($user){
        //         $msg->to(['hs.mahakhan@gmail.com','contact@hsconsultants.net']); // change this upon finishing
        // $msg->subject("login confirmation");
        //     });
        // }else if($currenttime<=$shifton){
        //     Mail::send('emails.login_notification',$mailuser,function($msg) use ($user){
        //         $msg->to(['hs.mahakhan@gmail.com','contact@hsconsultants.net']); // change this upon finishing
        // $msg->subject("login confirmation");
        //     });
        // }
        
        return response()->json([
            'token' => $token,
            'roles' => $roles,
            'users' => $users['users'],
            'active_users' => $users['active_users'],
            'permissions' => $permissions,
            'admin_user' => $userData,
        ]);
    }

    public function users($user, $role){
        $users = User::query()
        ->select(['id', 'avatar', 'name', 'sur_name', 'status','email'])
        ->with('roles:id,name')
        ->whereNotIn('id', [16,42,48,50,66])
        ->get();

        $activeUsers = $users->filter(function ($user, $key) {
            return $user->status == 1;
        })->values()->all();

        return [
            'active_users' => $activeUsers,
            'users' => $users,
        ];
    }

    

    // fetchCounselors() {
    //     var role = JSON.parse(localStorage.getItem("roles"))[0];
    //     var user = JSON.parse(localStorage.getItem("admin_user"));
    //     if (
    //         role == "Operations Manager" ||
    //         role == "SubAdmin" ||
    //         role == "Branch Manager"
    //     ) {
    //         this.counselorQuery = this.$helpers.convertObjectToQueryString({
    //             region: user.region
    //         });
    //     }
    //     axios
    //         .get("/api/admin/counselors?" + this.counselorQuery)
    //         .then(response => {
    //             this.counselors = response.data.filter(function(item){
    //                 if(item.status){
    //                     return item;
    //                 }
    //             });
    //             localStorage.setItem(
    //                 "counselors",
    //                 JSON.stringify(response.data)
    //             );
    //         })
    //         .finally(() => {});
    // },

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    public function getPerm($id){
        $user = User::where('id', $id)->first();

        // $permissions = $user->getAllPermissions()->pluck('name');
        $permissions = $user->getAllPermissions()->pluck('name');
        // $permissions = $user->getDirectPermissions()->pluck('name');

        return response()->json([
            'data'=>$permissions,
            'message' => 'Permission assigned successfully.'
        ]);
    }
    public function assignPer(Request $request){
        // $user = 58;
        $user = User::find($request->id);
        $permissionName = 4;
        // $user->syncPermissions(['events_edit_action', 'categories_add_action']);
        $user->syncPermissions($request->perm);
        // $user->givePermissionTo($request->perm);

        return response()->json(['message' => 'Permission assigned successfully.']);
    }
}
