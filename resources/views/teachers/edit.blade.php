@extends('layouts.app')
@section("title" , "edit teacher")
@section("content")
<form action="{{ route('teachers.update' , $teacher) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
         @csrf
         @method("PUT")
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">name</label>
        <input type="text" id="name" name="name" value="{{ $teacher->name }}" placeholder="Enter teacher name" required
               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div class="flex gap-6 flex-col">
       <div>
         <label for="image" class="block text-sm font-medium text-gray-700">Featured Image</label>
        <div class="mt-1 flex items-center">
            <input type="file" id="image" name="image" value="{{$teacher->image }}" 
                   class="block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-indigo-50 file:text-indigo-700
                          hover:file:bg-indigo-100"
                          >
        </div>
       </div>
          @if (isset($teacher) && $teacher->image)
            <img src="{{ asset('storage/teachers_images/' . basename($teacher->image)) }}" style="width:200px;" alt="">
        @endif
    </div>
    <div>
        <button type="submit"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Edit Teacher
        </button>
    </div>
</form>
@endsection
