<?php

namespace App\Http\Controllers;

use App\Models\Duration;
use Illuminate\Http\Request;

class DurationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $durations = Duration::all();
        return view("durations.index" , compact("durations"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("durations.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:40',
            'form' => 'required|date_format:H:i',
            'to' => 'required|date_format:H:i|after_or_equal:form'
        ]);
       Duration::create([
        'title' => $request->title,
        'form' => $request->form,
        'to' => $request->to
        ]);
        return redirect()->route("durations.index")->with('success' , 'duration created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Duration $duration)
    {
        // not nessery
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Duration $duration)
    {
        return view("durations.edit" , compact("duration"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Duration $duration)
    {
         $request->validate([
            'title' => 'required|string|max:40',
            'form' => 'required|date_format:H:i',
            'to' => 'required|date_format:H:i|after_or_equal:form'
        ]);
       $duration->update([
        'title' => $request->title,
        'form' => $request->form,
        'to' => $request->to
        ]);
        return redirect()->route("durations.index")->with('success' , 'duration created successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Duration $duration)
    {
        $duration->delete();
        return redirect()->route("durations.index");
    }
}
