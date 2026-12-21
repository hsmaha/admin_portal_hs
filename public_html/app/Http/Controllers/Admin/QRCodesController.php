<?php

namespace App\Http\Controllers\Admin;

use App\Branch;
use App\QRCode;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\QRCodesResource;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QRCodeGenerate;

class QRCodesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $qrcodes = QRCode::with('branch')->withCount('leads')->latest()->get();
        return new QRCodesResource($qrcodes);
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
           'link' => ['required', 'url'],
           'branch_id' => ['required','unique:qrcodes'],
       ]);

        $name = \Str::random(20).'.png';
        $qrcode =  QRCodeGenerate::format('png')->size(500)->generate($request->link);
        file_put_contents(public_path('codes/'.$name), $qrcode);
        QRCode::create([
            'link' => $request->link,
            'qrcode' => $name,
            'branch_id' => $request->branch_id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'QRCode Successfully added.'
        ]);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\QRCode  $qrcode
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $qrcode = QRCode::findOrFail($id);
        $qrcode->delete();

        return response()->json([
            'status' => true,
            'message' => 'QRCode Successfully Deleted.'
        ]);
    }

    public function statusChange(Request $request)
    {
        // QRCode::query()->update(['is_active' => 0]);
        $qrcode = QRCode::findOrFail($request->id);
        $qrcode->is_active = $request->is_active;
        $qrcode->save();
        return response()->json([
            'status' => true,
            'message' => 'Status Successfully Changed.'
        ]);
    }


    public function branches()
    {
        return Branch::all();
    }
}
