<?php

namespace App\Http\Controllers\Admin;

use App\User;
use App\Enquiry;
use App\Location;
use App\EnquiryRemark;
use Illuminate\Http\Request;
use App\Mail\SendOfficeLocation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Http\Resources\LocationResource;
use App\Http\Resources\LocationsResources;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;

class LocationsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $locations = Location::orderBy('id', 'DESC')->get();

        return new LocationsResources($locations);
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
    public function store(StoreLocationRequest $request)
    {
        Location::create($request->all());

        return response()->json(['status' => true, 'message' => 'Location successfully added']);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Location $location)
    {
        return new LocationResource($location);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Location $location)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateLocationRequest $request, Location $location)
    {
        $location->update($request->all());

        return response()->json(['status' => true, 'message' => 'Location successfully updated']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Location $location)
    {
        $location->delete();

        return response()->json(['status' => true, 'message' => 'Location successfully deleted']);
    }

    public function sendOfficeAddress(Request $request)
    {
        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $location = Location::findOrFail($request->location_id);
        $counselor = User::find($enquiry->user_id);

        if (!empty($counselor)) {
            $student_number = substr($enquiry->mobile_number, 1);
            $student_to = "92".$student_number;
           
            $message = 'You are welcome to visit our office and meet your counselor  ('.$counselor->name.'), Google Location: '.$location->google_map_link.'. Regards,HS Consultants';
            sendMessage($student_to, $message);
        }

        if ($enquiry->email == null) {
            return response()->json(['status' => false, 'message' => 'Enquiry does not have an email. but sms has been sent.']);
        }
        EnquiryRemark::create([
            'remarks' => 'Address Sent',
            'remarks_action_id' => 12,
            'enquiry_id' => $request->enquiry_id,
            'user_id' => auth()->id(),
        ]);
        Mail::to($enquiry->email)->send(new SendOfficeLocation($enquiry, $location));

        return response()->json(['status' => true, 'message' => 'Office Location successfully sent.']);
    }
}
