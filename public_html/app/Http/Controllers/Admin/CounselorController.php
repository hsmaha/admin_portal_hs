<?php

namespace App\Http\Controllers\Admin;

use App\Counselor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\CounselorsResource;

class CounselorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $counselors = Counselor::latest()->get();
        return new CounselorsResource($counselors);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required','unique:counselors','max:50'],
            'email' => ['required','unique:counselors','max:50','email'],
            'mobile' => ['required','max:20'],
            'designation' => ['required'],
            'joining_date' => ['required','date'],
            'ending_date' => ['required','date'],
            'years_of_experience' => ['required','max:10'],
            'successful_visa' => ['required'],
            'granted_scholarship' => ['required','max:30'],
           ]);


        $counselor =  Counselor::create($request->all());
        return response()->json(['status' => true, 'message' => 'Counselor successfully saved.']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Counselor  $counselor
     * @return \Illuminate\Http\Response
     */
    public function show(Counselor $counselor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Counselor  $counselor
     * @return \Illuminate\Http\Response
     */
    public function edit(Counselor $counselor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Counselor  $counselor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Counselor $counselor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Counselor  $counselor
     * @return \Illuminate\Http\Response
     */
    public function destroy(Counselor $counselor)
    {
        //
    }
}
