<?php

namespace App\Http\Controllers\Admin;

use App\Utility;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UtilityResource;

class UtilityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return UtilityResource::collection(Utility::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required','unique:utilities']
        ]);

        Utility::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Utility Successfully added.'
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Utility  $utility
     * @return \Illuminate\Http\Response
     */
    public function show(Utility $utility)
    {
        //
        return new UtilityResource($utility);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Utility  $utility
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Utility $utility)
    {
        //
        $validated = $request->validate([
            'title' => ['required','unique:utilities,title,'. $utility->id]
        ]);

        $utility->update($validated);
        return response()->json([
            'status' => true,
            'message' => 'Utility Successfully updated.'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Utility  $utility
     * @return \Illuminate\Http\Response
     */
    public function destroy(Utility $utility)
    {
        $utility->delete();

        return response()->json([
            'status' => true,
            'message' => 'Utility Successfully deleted.'
        ]);
    }
}
