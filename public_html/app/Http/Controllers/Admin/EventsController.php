<?php

namespace App\Http\Controllers\Admin;

use App\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\EventsResources;

class EventsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = auth()->user();

        $is_counselor = $user->hasRole('Counselor');
        $is_any_role = $user->hasRole(['SubAdmin', 'Operations Manager', 'Branch Manager']);
        $region = $user->province_id;
        $events = Event::query()->withCount(['enquires' => function ($query) use ($is_counselor,$region,$is_any_role) {
            $query->when($is_counselor, function ($sub_query) {
                $sub_query->where('user_id', auth()->id());
            })
            ->when($is_any_role, function ($sub_query, $any_role) use ($region) {
                $sub_query->whereIn('province_id', $region);
            });
        }])->latest()->get();
        return new EventsResources($events);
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
        // dd($request->all());
        $request->validate([
            'name' => ['required', 'max:150', 'unique:events'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
        ]);
        Event::create($request->all());

        return response()->json(['status' => true, 'message' => 'Event successfully saved.']);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Event $event)
    {
        return Event::findOrFail($event->id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Event $event)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'name' => ['required', 'max:150', 'unique:events,name,'.$event->id],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
        ]);
        $event->update($request->all());

        return response()->json(['status' => true, 'message' => 'Event successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return response()->json(['status' => true, 'message' => 'Event successfully deleted.']);
    }
}
