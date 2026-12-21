<?php

namespace App\Http\Controllers\Admin;

use App\PettyCash;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PettyCashResource;
use Storage;

class PettyCashController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $pettyCashes = PettyCash::query()
        ->applyFilters($request)
        ->latest()
        ->get();
        // $firstDayOfPreviousMonth1 = $date->copy()->startOfMonth()->subMonth()->toDateString();
        // $lastDayOfPreviousMonth1 = $date->copy()->subMonth()->endOfMonth()->toDateString();
        
        
        $date = Carbon::parse($request->start_date);
        $firstDayofPreviousMonth = $date->copy()->startOfMonth()->subMonth()->toDateString();
        $lastDayofPreviousMonth = $date->copy()->subMonth()->endOfMonth()->toDateString();

        $previousMonthsRemaining = PettyCash::query()
        ->when($request->province_id, function($query, $provinceId){
            $query->where('province_id', $provinceId);
        })
       ->whereDate('date', '>=', $firstDayofPreviousMonth)
       ->whereDate('date', '<=', $lastDayofPreviousMonth)
        ->get();

        $pettyCashesSum = $pettyCashes->sum('amount');
        $pettyCashesSumPreviousMonth = $previousMonthsRemaining->sum('amount');

        return new PettyCashResource([
            'pettyCashes' => $pettyCashes,
            'pettyCashesSum' => $pettyCashesSum,
            'pettyCashesSumPreviousMonth' => $pettyCashesSumPreviousMonth
        ]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'amount' => ['required'],
            'date' => ['required'],
            'purpose' => ['required'],
            'province_id' => ['required'],
        ]);

        $validatedData['user_id'] = auth()->id();
        PettyCash::create($validatedData);
        return response()->json(['status' => true, 'message' => 'Petty Cash successfully saved.']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PettyCash  $pettyCash
     * @return \Illuminate\Http\Response
     */
    public function show(PettyCash $pettyCash)
    {
        return new PettyCashResource($pettyCash);
    }

   

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PettyCash  $pettyCash
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PettyCash $pettyCash)
    {
        //
        $validatedData = $request->validate([
            'amount' => ['required'],
            'date' => ['required'],
            'purpose' => ['required'],
        ]);

        $pettyCash->update($validatedData);
        return response()->json(['status' => true, 'message' => 'Petty Cash successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PettyCash  $pettyCash
     * @return \Illuminate\Http\Response
     */
    public function destroy(PettyCash $pettyCash)
    {
        $pettyCash->delete();
        return response()->json(['status' => true, 'message' => 'Petty Cash successfully deleted.']);
    }

    public function updateImg(Request $request,$id){
        if($id != ""){
            $file = $request->file('image');
            $fileName = time().rand(111, 9999).".".$file->getClientOriginalExtension();
            Storage::disk('public')->put('payments/'.$fileName, file_get_contents($file));
            // $path=Storage::disk('public')->get('/storage/app/public/'.$image_path);
            // Storage::disk('public')->put('admin/'.$imageName, $photo);
            PettyCash::where('id',$id)->update([
                'img'=>$fileName
            ]);

            return response()->json([
                   'status'=>200,
                   'message'=>" su"
            ]);
        }
    } 
}
