<?php

namespace App\Http\Controllers\Admin;

use App\CreditCardLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreditCardLogRequest;
use App\Http\Resources\CreditCardLogResource;

class CreditCardLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //
        $creditCardLogs = CreditCardLog::with([
            'enquiry:id,first_name,last_name,user_id',
            'user','university:id,title','country','bank'
        ])
        ->applyFilters($request)
        ->latest()
        ->get();
        return CreditCardLogResource::collection($creditCardLogs);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreditCardLogRequest $request)
    {

        $user = auth()->user();
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user->id;
        CreditCardLog::create($validatedData);

        return response()->json(['status' => true, 'message' => 'Credit Card Log successfully added.']);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\CreditCardLog  $creditCardLog
     * @return \Illuminate\Http\Response
     */
    public function show($creditCardLogId)
    {
       return CreditCardLog::with('enquiry','university')->findOrFail($creditCardLogId);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\CreditCardLog  $creditCardLog
     * @return \Illuminate\Http\Response
     */
    public function update(CreditCardLogRequest $request, $creditCardLogId)
    {
        $creditCardLog = CreditCardLog::findOrFail($creditCardLogId);
        $creditCardLog->update($request->validated());

        return response()->json(['status' => true, 'message' => 'Credit Card Log successfully updated.']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\CreditCardLog  $creditCardLog
     * @return \Illuminate\Http\Response
     */
    public function destroy($creditCardLogId)
    {
        $creditCardLog = CreditCardLog::findOrFail($creditCardLogId);
        $creditCardLog->delete();

        return response()->json(['status' => true, 'message' => 'Credit Card Log successfully deleted.']);
        
    }
}
