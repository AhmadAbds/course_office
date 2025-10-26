<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        $categories = $categories->map(function($category){
            return [
                'id' => $category->id,
                'title' => $category->title,
                'description' => $category->description,
                'image_url' => $category->image_url,
                'created_at' => $category->created_at,
                'updated_at' => $category->updated_at
            ];
        });
        if ($categories->isEmpty()) {
            return response()->json(["message" => "No categories found"] , 404);
        }
        return response()->json(["categories" => $categories]);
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
        $category = Category::find($id);
        if (!$category) {
            return response()->json(["message" => "there is no category for id"] , 404);
        }
        $category->load("courses.cities");
        if ($category->courses->isEmpty()) {
            return response()->json(["message" => "No courses found for category"] , 404);
        }
        $transformedCategory = [
                'id' => $category->id,
                'title' => $category->title,
                'description' => $category->description,
                'image' => $category->image_url,
                'created_at' => $category->created_at,
                'updated_at' => $category->updated_at   ,
                'courses' => $category->courses->map(function ($course){
                    return [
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
                })
        ];
        return response()->json(["category" => $transformedCategory]);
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
