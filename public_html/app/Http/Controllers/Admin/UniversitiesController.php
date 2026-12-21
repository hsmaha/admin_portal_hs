<?php

namespace App\Http\Controllers\Admin;

use File;
use Image;
use Validator;
use App\Country;
use App\University;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class UniversitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $country = Country::where('slug', $request->country)->first();
        return University::withCount(['courses','applications','visagrants' => function($query){
            return $query->where('process_status', 'visa-center')->where('visa_status', 'Visa Grant');
        }])
        ->where('country_id', $country->id)
        ->orderBy('visagrants_count','DESC')
        ->get();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        return [
            'countries' => Country::all(),
            'country' => Country::where('slug', $request->country)->first()
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
        $universityData = json_decode($request->data, true);

        $validator = Validator::make($universityData, [
            'title' => ['required', 'string', 'max:255', 'unique:universities'],
        ]);

        if (!$validator->passes()) {
            return response()->json(['message'=> 'Validation Errors','errors'=> $validator->errors()], 422);
        }
        $validator2 = Validator::make($request->all(), [
            'logo' => 'image|nullable'
        ]);

        if (!$validator2->passes()) {
            return response()->json(['message'=> 'Invalid Image upload.','errors'=> $validator2->errors()], 422);
        }

     
        if ($request->file('logo') != null) {
            $universityData['logo'] = $this->imageUpload($request);
        }
        $universityData['user_id'] = auth()->id();
        $university = University::create($universityData);

        Storage::disk('public')->makeDirectory('/universities/'.$university->id);

        return response()->json(['status' => true, 'message' => 'University successfully saved.', 'id' => $university->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\University  $university
     * @return \Illuminate\Http\Response
     */
    public function show(University $university)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\University  $university
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $university = University::withTrashed()->where('id', $id)->first();
        $directory = '/universities/'.$university->id;

        if(!Storage::disk('public')->has($directory)){
            Storage::disk('public')->makeDirectory($directory);
        }
        return [
            'university' => $university,
            'countries' => Country::all(),
            'country' => Country::where('id', $university->country_id)->first()
        ];
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\University  $university
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, University $university)
    {
        $universityData = json_decode($request->data, true);
       
        $validator = Validator::make($universityData, [
            'title' => ['required', 'string', 'max:255', 'unique:universities,title,'.$university->id],
        ]);

        if (!$validator->passes()) {
            return response()->json(['message'=> 'Validation Errors','errors'=> $validator->errors()], 422);
        }
        $validator2 = Validator::make($request->all(), [
            'logo' => 'image|nullable'
        ]);

        if (!$validator2->passes()) {
            return response()->json(['message'=> 'Invalid Image upload.','errors'=> $validator2->errors()], 422);
        }
        
        if ($request->file('logo') != null) {
            $universityData['logo'] = $this->imageUpload($request);
        }
        $universityData['user_id'] = auth()->id();
        $university = $university->update($universityData);

       

        return response()->json(['status' => true, 'message' => 'University successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\University  $university
     * @return \Illuminate\Http\Response
     */
    public function destroy(University $university)
    {
        $university->delete();
        return response()->json(['status' => true, 'message' => 'The selected university was successfully deleted']);
    }

    /**
    * Remove the specified resource from storage.
    *
    * @param  \App\University  $university
    * @return \Illuminate\Http\Response
    */
    public function permanenetDestroy(Request $request)
    {
        $university = University::onlyTrashed()->where('id', $request->id)->first();
        if (!empty($university->logo)) {
            $logo_path = public_path('uploads/university/'.$university->logo);
            if (File::exists($logo_path)) {
                File::delete($logo_path);
            }
        }
        $university->courses()->delete();
        $university->forceDelete();
        return response()->json(['status' => true, 'message' => 'The selected university was successfully deleted permanently']);
    }

    public function removeImage(Request $request)
    {
        $university = University::where('id', $request->id)->first();
        if (!empty($university->logo)) {
            $logo_path = public_path('uploads/university/'.$university->logo);
            if (File::exists($logo_path)) {
                File::delete($logo_path);
            }
        }
        $university->logo = null;
        $university->save();
        return response()->json(['status' => true, 'message' => 'The university logo successfully removed.']);
    }

    public function imageUpload(Request $request, $university = null)
    {
        $logo = $request->file('logo');
        if ($logo !== null) {
            $name = sha1(date('YmdHis').str_random(30));
            $save_name = $name.'.'.$logo->getClientOriginalExtension();
            if (!is_dir(public_path('/uploads'))) {
                mkdir(public_path('/uploads'), 0777);
            }
            if (!is_dir(public_path('/uploads/university'))) {
                mkdir(public_path('/uploads/university'), 0777);
            }
       
            if (!empty($university->logo)) {
                $logo_path = public_path('uploads/university/'.$university->logo);
                if (File::exists($logo_path)) {
                    File::delete($logo_path);
                }
            }
            Image::make($logo)->save(public_path('/uploads/university').'/'.$save_name);
            return $save_name;
        }
    }

    public function deletedUniversities()
    {
        return University::withCount('courses')->onlyTrashed()->get();
    }

    public function restoreUniversities(Request $request)
    {
        $university = University::onlyTrashed()->where('id', $request->id)->first();
        $university->restore();

        return response()->json(['status' => true, 'message' => 'The selected university was successfully restored']);
    }
}
