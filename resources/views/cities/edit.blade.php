@extends('layouts.app')
@section("title" , "edit city")
@section("content")
<form action="{{ route('cities.update' , $city) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
         @csrf
         @method("PUT")
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">name</label>
        <input type="text" id="name" name="name" value="{{ $city->name }}" placeholder="Enter blog name" required
               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    
    <div>
        <button type="submit"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Edit Category
        </button>
    </div>
</form>
@endsection