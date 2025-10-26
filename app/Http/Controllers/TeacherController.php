<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return view("teachers.index" , compact("teachers"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("teachers.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:70',
            'image' => 'required|image'
        ]);
        $imagePath = $request->file("image")->store('teachers_images' , 'public');
         Teacher::create([
            "name" => $request->name,
            "image" => $imagePath
        ]);
        
        return redirect()->route("teachers.index")->with(["message" => "teacher created successfully"]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        return view("teachers.show" , compact("teacher"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view("teachers.edit", compact("teacher"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
         $request->validate([
            'name' => 'required|string|max:70',
            'image' => 'sometimes|image'
        ]);
        if ($request->hasFile("image")) {
             $imagePath = $request->file("image")->store('teachers_images' , 'public');
             Storage::disk('public')->delete($teacher->image);
             $teacher->update(['image' => $imagePath]);
        }
        $teacher->update([
            'name' => $request->name
        ]);
        return redirect()->route("teachers.index")->with(["message" => "teacher updated successfully"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
         if ($teacher->image && Storage::disk('public')->exists($teacher->image)) {
        Storage::disk('public')->delete($teacher->image);
    }
    $teacher->delete();
return redirect()->route("teachers.index")->with(["message" => "teacher delete successfully"]);
    }
}
