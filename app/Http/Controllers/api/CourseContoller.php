<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseContoller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $course = Course::find($id);
        $course->load(["cities" , "duration"]);
         if (!$course) {
            return response()->json(["message" => "not found course"] , 404);
        }
        $transformedCourse = [
                        'id' => $course->id ,
                        'title' => $course->title ,
                        'description' => $course->description ,
                        'image_url' => $course->image_url ,
                        'price' => $course->price,
                        'currency' => $course->currency,
                        'teacher' => $course->teacher->name,
                        'form' => $course->duration->form,
                        'to' => $course->duration->to,
                        'cities' => $course->cities->map(function($city){
                            return [
                                'id' => $city->id,
                                'name' => $city->name
                            ];
                        })
        ];
        return response()->json(["category" => $transformedCourse]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
