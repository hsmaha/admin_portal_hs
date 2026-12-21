<?php

namespace App\Http\Controllers\Admin;

use Hash;
use Image;
use Storage;
use App\User;
use App\SocialAudit;
use App\AuditView;
use App\HsEmployee;
use Pusher\Pusher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Mail\Welcome;
use App\Mail\SocialAuditMail;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Schema;

class UserProfileController extends Controller
{
    public function getProfile(Request $request)
    {
        $user = auth()->user();
        $user->load('roles');
        $user = array_merge($user->toArray(), ['permissions' => $user->getAllPermissions()]);

        return new UserResource($user);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $image = $request->avatar;
        $image_change = $request->image_change;
        if ($image_change == true) {
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace('data:image/jpeg;base64,', '', $image);
            $image = str_replace('data:image/jpg;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $imageName = str_random(10).'.'.'jpg';
            $photo = Image::make(base64_decode($image))->encode();
            Storage::disk('public')->put('admin/'.$imageName, $photo);
            Storage::disk('public')->delete('admin/'.$user->avatar);
            $user->avatar = $imageName;
        }

        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Profile successfully updated',
            'admin_user' => ['name' => $user->name, 'avatar' => $user->avatar],
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|string|min:6',
            'password_confirmation' => 'required|same:new_password',
        ]);
        $user = auth()->user();

        if (Hash::check($request->old_password, $user->password)) {
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json(['status' => true, 'message' => 'Password sucessfuly changed']);
        } else {
            return response()->json(['status' => false, 'message' => 'Your old password does not match.']);
        }
    }

    public function logout(Request $request)
    {
        $app_key = config('broadcasting.connections.pusher.key');
        $app_secret = config('broadcasting.connections.pusher.secret');
        $app_id = config('broadcasting.connections.pusher.app_id');
        $app_cluster = config('broadcasting.connections.pusher.options.cluster');
        $pusher = new Pusher(
            $app_key,
            $app_secret,
            $app_id,
            array(
                'cluster' => $app_cluster,
                'useTLS' => true,
                'curl_options' => array(CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4),
            )
        );

        $response = $pusher->get('/channels/presence-online/users');
        return response()->json($response);
        if ($response['status'] == 200) {
            // convert to associative array for easier consumption
            $users = json_decode($response['body'], true)['users'];
        }
    }
    public function welcome_email(){
        $name="maha";
        Mail::to([
            // $user->email,
            // 'contact@hsconsultants.net',
            // 'ahmed@hsconsultants.net',
            // 'mohsin@hsconsultants.net',
            'hs.mahakhan@gmail.com',
            // 'humail@hsconsultants.net',
        ])->send(new Welcome($name));
    }


    public function createAudit(Request $request)
    {
        $userdata = $request->input('userData');
        $title = $request->input('title');
        SocialAudit::create([
            'title'=>$title
       ] );
        foreach ($userdata as $item) {
            $name = $item['name'];
            $email = $item['email'];
            $reaction = $item['reaction'];
            $user_id = $item['id'];
            
            $record = AuditView::where('name', $name)
            ->where('email', $email)->first();
            if ($record) {
                $record->total_reactions += $reaction;
                $record->save();
                SocialAudit::where('title', $title)->update([$name => $reaction]);
            }else{
                AuditView::create([
                    'name'=>$name,
                    'email'=>$email,
                    'total_reactions'=>$reaction,
                    'user_id'=>$user_id
                ]);
                if (!Schema::hasColumn('social_audits', $name)) {
                    Schema::table('social_audits', function ($table) use ($name) {
                        $table->string($name)->nullable();
                    });
                   
                }
                SocialAudit::where('title', $title)->update([$name => $reaction]);

            }
    }
        return response()->json([
            'status'=>200,
            'message'=>"Audit has been Added Successfully"
        ]);

    }

    public function getsocialAudit(){
        $audit=AuditView::get();
        $postCount=SocialAudit::count();
        return response()->json([
            'status'=>200,
            'data'=>$audit,
            'postCount'=>$postCount
        ]);
    }
    public function getsocialAuditUser($name){
        $Userpost=SocialAudit::select('title',$name)->get();
        return response()->json([
            'status'=>200,
            'data'=>$Userpost,
        ]);

    }

    public function socialAuditUser(Request $request){
        $name=$request->name;
        $email=$request->email;
        $social_audit_data=SocialAudit::select('post_id','title',$name)->get();
        // return $data;
        $pdfsData = [];
            if(count($social_audit_data) > 0){
                $pdf = App::make('dompdf.wrapper');
                $view = view('pages.social_audit_user_report',compact('social_audit_data','name'))->render();
                $pdf->loadHTML($view)->setPaper('a4', 'landscape');
                $pdfData = $pdf->output();
                $pdfsData[0]['pdf'] = $pdfData;
                $pdfsData[0]['name'] = $name;
            }
        Mail::to('hs.mahakhan@gmail.com')->send(new SocialAuditMail($pdfsData, date('F')));

        return response()->json([
            'status'=>200,
            'message'=>"Email forwarded successfully!",
        ]);

    }

    public function employeeList(){
        $employees=HsEmployee::get();
        return response()->json([
            'status'=>200,
            'data'=>$employees
        ]);
    }

}
