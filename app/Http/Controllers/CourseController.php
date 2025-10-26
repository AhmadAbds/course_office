<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Course;
use App\Models\Duration;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       
        $search = $request->input("title");
        $categoryId = $request->input("category_id");
        $cityIds = $request->input("cities");
        
        $courses = Course::with(['category' , 'cities' , 'duration' , 'teacher'])->when($search , function($query) use ($search) {
            $query->where('title' , 'like' ,'%'. $search . '%');
        })->when($categoryId , function($query) use ($categoryId) {
            $query->where('category_id' ,$categoryId);
        })->when($cityIds , function($query) use ($cityIds) {
              $query->whereHas('cities', function($cityQuery) use ($cityIds) {
                $cityQuery->whereIn('city_id', $cityIds); // استخدم whereIn للمصفوفة
            });
        })->get();
        $categories = Category::all();
        $cities = City::all();
        return view("courses.index" , compact("courses" , "categories" , "cities"));
    }

  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = Teacher::all();
        $categories = Category::all();
        $durations = Duration::all();
        $cities = City::all();
        return view("courses.create" , compact("teachers" , "categories" , "durations" , "cities"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'duration_id' => 'required|exists:durations,id',
            'teacher_id' => 'required|exists:teachers,id',
            'title' => 'required|string|unique:courses',
            'description' => 'required|string',
            'image' => 'required|image',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:USD,EUR,SYR,GBP',
            'cities' => 'array',
            'cities.*' => 'required|exists:cities,id',
        ]);
        $imagePath = $request->file('image')->store('course_images', 'public');
        $course = Course::create([
            'category_id' => $request->input('category_id'),
            'teacher_id' => $request->input('teacher_id'),
            'duration_id' => $request->input('duration_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'image' => $imagePath,
            'price' => $request->input("price"),
            'currency' => $request->input("currency")
        ]);
        $course->cities()->attach($request->input('cities'));
        return redirect()->route("courses.index")->with('success' , 'course created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view("courses.show" , compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
         $teachers = Teacher::all();
        $categories = Category::all();
        $durations = Duration::all();
        $cities = City::all();
        return view("courses.edit" , compact("course","teachers" , "categories" , "durations" , "cities"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
         $request->validate([
            'category_id' => 'required|exists:categories,id',
            'duration_id' => 'required|exists:durations,id',
            'teacher_id' => 'required|exists:teachers,id',
            'title' => 'required|string|unique:courses,title,' . $course->id ,
            'description' => 'required|string',
            'image' => 'sometimes|image',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:USD,EUR,SYR,GBP',
            'cities' => 'required|array|exists:cities,id'
        ]);

         if ($request->hasFile("image")) {
             $imagePath = $request->file('image')->store('course_images', 'public');
             Storage::disk('public')->delete($course->image);
             $course->update(['image' => $imagePath]);
         }
         $course->update([
            'category_id' => $request->input('category_id'),
            'teacher_id' => $request->input('teacher_id'),
            'duration_id' => $request->input('duration_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'price' => $request->input("price"),
            'currency' => $request->input("currency")
         ]);
         $course->cities()->sync($request->input('cities'));
         return redirect()->route("courses.index")->with('success' , 'course updated complete');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
         if ($course->image && Storage::disk('public')->exists($course->image)) {
        Storage::disk('public')->delete($course->image);
    }
        $course->delete();
         return redirect()->route("courses.index")->with('success' , 'course deleted complete');
    }


      public function index_courses_student(Request $request)
    {
       
        $search = $request->input("title");
        $categoryId = $request->input("category_id");
        $cityIds = $request->input("cities");
        
        $courses = Course::with(['category' , 'cities' , 'duration' , 'teacher'])->when($search , function($query) use ($search) {
            $query->where('title' , 'like' ,'%'. $search . '%');
        })->when($categoryId , function($query) use ($categoryId) {
            $query->where('category_id' ,$categoryId);
        })->when($cityIds , function($query) use ($cityIds) {
              $query->whereHas('cities', function($cityQuery) use ($cityIds) {
                $cityQuery->whereIn('city_id', $cityIds); // استخدم whereIn للمصفوفة
            });
        })->get();
        $categories = Category::all();
        $cities = City::all();
        return view("courses.courses" , compact("courses" , "categories" , "cities"));
    }
}
