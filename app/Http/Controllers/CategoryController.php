<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $categories = Category::all();
      return view("categories.index" , compact("categories"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image'
        ]);
        
       $imagePath = $request->file('image')->store('category_images', 'public');
       $category = Category::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath
        ]);
        $category->save();
        return redirect()->route('categories.index')->with(["message" => "category created successfully"]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view("categories.show" , compact("category"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
         return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
          $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'sometimes|image'
        ]);
         if ($request->hasFile("image")) {
             $imagePath = $request->file('image')->store('category_images', 'public');
             // فيه طريقتين لحذف الصورة القديمة
             Storage::disk('public')->delete($category->image);
             // طريقة 2
             // unlink(storage_path("app/public/category_images/$category->image"));
             $category->update(['image' => $imagePath]);
         }
         $category->update([
            "title" => $request->title,
            "description" => $request->description , 
        
         ]);
        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
       if ($category->image && Storage::disk('public')->exists($category->image)) {
        Storage::disk('public')->delete($category->image);
    }
        $category->delete();
        
        return redirect()->route('categories.index')->with('success', 'تم حذف التصنيف بنجاح');
    }
}
