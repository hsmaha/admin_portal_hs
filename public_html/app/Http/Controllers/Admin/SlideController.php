<?php

namespace App\Http\Controllers\Admin;

use App\Slide;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class SlideController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $slides = Slide::orderBy('id','desc')->get();
        return $slides;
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
        $request->validate([
            'slide' => 'image',
            'slidetab' => 'required'
        ]);
        if ($request->hasFile('slide')) {
            $slideImage = $request->file('slide');
            $name = sha1(date('YmdHis') . str_random(30));
            $slideName = $name . '.' . $slideImage->getClientOriginalExtension();
            $request->slide->move(public_path('/uploads/slides'), $slideName);
            $slide = new Slide;
            $slide->image = $slideName;
            $slide->tab = $request->slidetab;
            $slide->save();

            return response()->json(['status' => true, 'message' => 'Slide sucessfuly added']);

        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Slide  $slide
     * @return \Illuminate\Http\Response
     */
    public function show(Slide $slide)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Slide  $slide
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Slide $slide)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Slide  $slide
     * @return \Illuminate\Http\Response
     */
    public function destroy(Slide $slide)
    {
        $slideImage = public_path('uploads/slides/'.$slide->image);
        if (File::exists($slideImage)) {
            File::delete($slideImage);
        }
        $slide->delete();
        return response()->json(['status' => true, 'message' => 'Slide sucessfuly deleted']);
    }
}
