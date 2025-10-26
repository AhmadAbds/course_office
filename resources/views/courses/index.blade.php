@extends('layouts.app')
@section("title" , "categories-table")
@section("content")
 <h1 class="text-2xl font-bold text-gray-800 mb-2">Courses</h1>
 <form action="{{ route("courses.index") }}" method="GET" class="mb-3 flex items-center justify-between gap-4 flex-wrap" >
   <div>
        <label for="title" class="block text-sm font-medium text-gray-700">title</label>
        <input type="text" id="title" name="title" placeholder="Search by title" 
               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>
   <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
        <select name="category_id" id="category_id" class="mt-1 block w-[220px] px-3 py-2 border border-gray-300 rounded-md shadow-sm" >
           <option value="">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->title }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
                <label  class="block text-sm font-medium text-gray-700 mb-1">Cities</label>
                <div class="flex flex-wrap gap-2">
                   @foreach($cities as $city)
            <label class="inline-flex items-center">
                <input type="checkbox" name="cities[]" 
                       value="{{ $city->id }}"
                       {{ in_array($city->id, (array)request('cities')) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <span class="ml-2">{{ $city->name }}</span>
            </label>
            @endforeach
                </div>
            </div>
            <input type="submit" class="bg-blue-500 hover:bg-blue-600 text-white  py-2 px-4 rounded-md text-center cursor-pointer" value="search" >
 </form>
 <div class="flex justify-between items-center" >
        <div class="text-gray-600">Manage your courses</div>
        <div>
           <a href="{{ route("courses.create") }}">
             <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center ">
                <i class="fas fa-plus mr-2"></i>
                Add Course
            </button>
           </a>
        </div>
        </div>

        <div class="overflow-x-auto mt-2">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teacher</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">City</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ( $courses as $course )
                        <tr class="hover:bg-gray-50 border-b border-gray-200">
                        <td class="px-6 py-4 ">{{ $course->id }}</td>
                        <td class="px-6 py-4  font-medium">{{ $course->title }}</td>
                        <td class="px-6 py-4  text-gray-500 tracking-wide">{{ $course->category->title }}</td>
                        <td class="px-6 py-4  text-gray-500 tracking-wide">{{ $course->teacher->name }}</td>
                        <td class="px-6 py-4  text-gray-500 tracking-wide">{{ $course->duration->form }}/{{ $course->duration->to }}</td>
                        <td class="px-6 py-4  text-gray-500 tracking-wide flex gap-2 flex-wrap">
                             @foreach($course->cities as $city)
                        <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                        {{ $city->name }}
                        </span>
                         @endforeach
                        </td>
                        <td class="px-6 py-4  text-gray-500 tracking-wide">{{ $course->price }} {{ $course->currency }}</td>
                        <td class="px-6 py-4 ">
                            <div class="flex space-x-2">
                              <a href="{{ route("courses.show", $course) }}">
                                  <button class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-eye"></i>
                                </button>
                              </a> 
                               <a href="{{ route("courses.edit" , $course) }}">
                                 <button class="text-yellow-500 hover:text-yellow-700">
                                    <i class="fas fa-edit"></i>
                                </button>
                               </a>
                               <form action="{{ route("courses.destroy" , $course) }}" method="POST">
                                @method("delete")
                                @csrf
                                 <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure you want to delete?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                               </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                <td class="text-gray-600 text-end pt-2 pb-2" colspan="4" >no results</td>
            </tr>
                    @endforelse
                    
                </tbody>
            </table>
        </div>
@endsection
