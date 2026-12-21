<?php

namespace App\Http\Controllers\Admin;

use App\OfficeUtility;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\OfficeUtilityResource;

class OfficeUtilityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $office_utilities = OfficeUtility::query()
        ->with(['province','bank','utility'])
        ->latest()
        ->get();

        return OfficeUtilityResource::collection($office_utilities);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'utility_id' => ['required'],
            'amount' => ['required'],
            'province_id' => ['required'],
            'payment_mode' => ['required'],
            'bank_id' => ['nullable'],
            'date' => ['required'],
        ]);

        OfficeUtility::create($validatedData);
        return response()->json(['status' => true, 'message' => 'Office utility successfully added.']);

    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(OfficeUtility $officeUtility)
    {
        $officeUtility->load('utility','bank');
        return new OfficeUtilityResource($officeUtility);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OfficeUtility $officeUtility)
    {
        $validatedData = $request->validate([
            'utility_id' => ['required'],
            'amount' => ['required'],
            'province_id' => ['required'],
            'payment_mode' => ['required'],
            'bank_id' => ['nullable'],
            'date' => ['required'],
        ]);

        $officeUtility->update($validatedData);

        return response()->json(['status' => true, 'message' => 'Office utility successfully updated.']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(OfficeUtility $officeUtility)
    {
        $officeUtility->delete();
        return response()->json(['status' => true, 'message' => 'Office utility successfully deleted.']);

    }
}
