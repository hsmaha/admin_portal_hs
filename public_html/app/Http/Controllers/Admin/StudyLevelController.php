<?php

namespace App\Http\Controllers\Admin;

use App\QualificationLevel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class StudyLevelController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Manage Data');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $qualification_levels = QualificationLevel::latest()->get();

        return view('admin.qualification_levels.index', compact('qualification_levels'));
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
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate(
                [
                'title' => 'required|unique:qualification_levels|max:80',
                ]
            );

        QualificationLevel::create(['title' => $request->title]);
        Toastr::success('QualificationLevel Successfully added.');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param \App\QualificationLevel $qualificationLevel
     *
     * @return \Illuminate\Http\Response
     */
    public function show(QualificationLevel $qualificationLevel)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\QualificationLevel $qualificationLevel
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($qualificationlevelId)
    {
        $qualificationLevel = QualificationLevel::find($qualificationlevelId);

        return view('admin.qualification_levels.edit', compact('qualificationLevel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\QualificationLevel  $qualificationLevel
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $qualificationlevelId)
    {
        $qualificationLevel = QualificationLevel::find($qualificationlevelId);

        $validatedData = $request->validate(
            [
            'title' => 'required|max:80|unique:qualification_levels,title,'.$qualificationLevel->id,
            ]
            );

        $qualificationLevel->update(['title' => $request->title]);

        Toastr::success('QualificationLevel Successfully Updated.');

        return redirect()->route('admin.qualificationlevels.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\QualificationLevel $qualificationLevel
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($qualificationlevelId)
    {
        $qualificationLevel = QualificationLevel::find($qualificationlevelId);
        $qualificationLevel->delete();
        Toastr::success('QualificationLevel Successfully Deleted.');

        return redirect()->route('admin.qualificationlevels.index');
    }
}