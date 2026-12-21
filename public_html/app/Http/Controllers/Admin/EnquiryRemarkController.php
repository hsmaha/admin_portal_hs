<?php

namespace App\Http\Controllers\Admin;

use App\Enquiry;
use App\EnquiryRemark;
use App\Http\Controllers\Controller;
use App\Mail\PotentialStudent;
use App\RemarksAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnquiryRemarkController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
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
    public function store(Request $request)
    {
        $request->validate([
            'remarks' => 'required',
            'remarks_action_id' => 'required',
            'visa_date' => 'nullable|date',
        ]);
        $request->request->add(['user_id' => auth()->id()]);

        // If remarks action is Fees Collected or Documents Collected
        // if (in_array($request->remarks_action_id, [2, 3])) {
        //     $enquiry = Enquiry::findOrFail($request->enquiry_id);
        //     $counselorName = auth()->user()->name;
        //     Mail::to([
        //         config('app.director_email'),
        //         config('app.hs_email'),
        //         'contact@hsconsultants.net'
        //     ])->send(new PotentialStudent($enquiry, $counselorName,$request->remarks));
        // }

        EnquiryRemark::create($request->all());

        return response()->json(['status' => true, 'message' => 'Remarks successfully added.']);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(EnquiryRemark $enquiryRemark)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(EnquiryRemark $enquiryRemark)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, EnquiryRemark $enquiryRemark)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($enquiryRemarkId)
    {
        $enquiryRemark = EnquiryRemark::find($enquiryRemarkId);
        $enquiryRemark->delete();

        return response()->json(['status' => true, 'message' => 'Remarks successfully deleted.']);
    }

    public function remarksActions()
    {
        return RemarksAction::where('for_page', 'enquiry')->get();
    }

}
