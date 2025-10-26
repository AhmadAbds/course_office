@extends('layouts.app')
@section("title" , "Add Teacher")
@section("content")
<form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    <a href="{{ route('teachers.index') }}" class="text-sm font-medium inline-flex items-center mb-6 text-indigo-600 hover:text-indigo-800 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
       Back
    </a>
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">name</label>
        <input type="text" id="name" name="name" placeholder="Enter teacher name" required
               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('name')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-gray-700">Featured Image</label>
        <div class="mt-1 flex items-center">
            <input type="file" id="image" name="image" required
                   class="block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-indigo-50 file:text-indigo-700
                          hover:file:bg-indigo-100">
        </div>
        @error('image')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>
    <div>
        <button type="submit"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Add Teacher
        </button>
    </div>
</form>
@endsection