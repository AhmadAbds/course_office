<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::all();
        return view("services.index" , compact("services"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("services.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image'
        ]);
         $imagePath = $request->file('image')->store('service_image', 'public');
         Service::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath
        ]);
          return redirect()->route('services.index')->with(["message" => "service created successfully"]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view("services.show" , compact("service"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view("services.edit" , compact("service"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
          $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image'
        ]);
         if ($request->hasFile("image")) {
             $imagePath = $request->file('image')->store('service_images', 'public');
             Storage::disk('public')->delete($service->image);
             $service->update(['image' => $imagePath]);
         }
         $service->update([
            "title" => $request->title,
            "description" => $request->description , 
         ]);
        return redirect()->route('services.index');
    }

    /**
     * give delated_at value and transforme the service to the trash
     */
    public function destroy(Service $service)
    {
        $service->delete();   
        return redirect()->route('services.index')->with('success', 'deleted service successfully');
    }
    /**
     * get all services that have value in deleated_at. 
     */
    public function trash(){
        $trashedServices = Service::onlyTrashed()->get();
        return view('services.trash' , compact('trashedServices'));
    }
    /**
     * Delelt and can't reback
     */
    public function forceDelete($id){
        $service = Service::withTrashed()->find($id);
          if ($service->image && Storage::disk('public')->exists($service->image)) {
        Storage::disk('public')->delete($service->image);
    }
        if ($service) {
            $service->forceDelete();
            return redirect()->route("services.index");
        }
        return redirect()->route('services.index')->with("error" , "service not found");
    }
    /**
     * transform service from trash to index
     */
    public function restore($id){
        $service = Service::withTrashed()->find($id);
        if ($service) {
            $service->restore();
            return redirect()->route('services.index')->with("success" , "Service restore succfully");
        }

        return redirect()->route('services.index')->with("error" , "service not found");
    }

}
