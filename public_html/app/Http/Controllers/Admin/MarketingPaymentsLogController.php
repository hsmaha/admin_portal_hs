<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MarketingPaymentLogRequest;
use App\Http\Resources\MarketingPaymentsLogResource;
use App\MarketingPaymentsLog;
use Illuminate\Http\Request;

class MarketingPaymentsLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $marketingPaymentsLogs = MarketingPaymentsLog::with(['bank'])
            ->applyFilters($request)
            ->latest()
            ->get();
        return MarketingPaymentsLogResource::collection($marketingPaymentsLogs);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MarketingPaymentLogRequest $request)
    {

        $user = auth()->user();
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user->id;
        MarketingPaymentsLog::create($validatedData);

        return response()->json(['status' => true, 'message' => 'Marketing Payment Log successfully added.']);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\MarketingPaymentsLog  $marketingPaymentLog
     * @return \Illuminate\Http\Response
     */
    public function show($marketingPaymentId)
    {
        return MarketingPaymentsLog::with('enquiry', 'university')->findOrFail($marketingPaymentId);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\MarketingPaymentsLog  $marketingPaymentLog
     * @return \Illuminate\Http\Response
     */
    public function update(MarketingPaymentLogRequest $request, $marketingPaymentId)
    {
        $marketingPaymentLog = MarketingPaymentsLog::findOrFail($marketingPaymentId);
        $marketingPaymentLog->update($request->validated());

        return response()->json(['status' => true, 'message' => 'Marketing Payment Log successfully updated.']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\MarketingPaymentsLog  $marketingPaymentLog
     * @return \Illuminate\Http\Response
     */
    public function destroy($marketingPaymentId)
    {
        $marketingPaymentLog = MarketingPaymentsLog::findOrFail($marketingPaymentId);
        $marketingPaymentLog->delete();

        return response()->json(['status' => true, 'message' => 'Marketing Payment Log successfully deleted.']);

    }
}
