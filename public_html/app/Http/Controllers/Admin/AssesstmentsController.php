<?php

namespace App\Http\Controllers\Admin;

use App\Assesstment;
use App\Http\Controllers\Controller;
use App\Http\Resources\AssesstmentResource;
use App\Http\Resources\AssesstmentsResources;
use App\Http\Requests\StoreAssesstmentRequest;
use App\Http\Requests\UpdateAssesstmenRequest;

class AssesstmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $assesstments = Assesstment::orderBy('id','DESC')->get();

        return new AssesstmentsResources($assesstments);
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
    public function store(StoreAssesstmentRequest $request)
    {
        $data = $request->all();
        $data['user_id'] = auth()->id();
        Assesstment::create($data);

        return response()->json(['status' => true, 'message' => 'Assesstment successfully added']);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($enquiryId)
    {

       $assesstment = Assesstment::with('country')->where('enquiry_id', $enquiryId)->get();

       return $assesstment;
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Assesstment $assesstment)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAssesstmenRequest $request, Assesstment $assesstment)
    {
       $assesstment->update($request->all());

        return response()->json(['status' => true, 'message' => 'Assesstment successfully updated']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Assesstment $assesstment)
    {
        $assesstment->delete();

        return response()->json(['status' => true, 'message' => 'Assesstment successfully deleted']);
    }
}
