@extends('layouts.app')
@section("title" , "categories-table")
@section("content")
 <div class="flex justify-between" >
          <div>
              <h1 class="text-2xl font-bold text-gray-800 mb-2">Categories</h1>
        <p class="text-gray-600 mb-6">Manage your categories</p>
          </div>
        
        <div class="mb-4">
           <a href="{{ route("categories.create") }}">
             <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center ">
                <i class="fas fa-plus mr-2"></i>
                Add Category
            </button>
           </a>
        </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ( $categories as $category )
                        <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 border-b border-gray-200">{{ $category->id }}</td>
                        <td class="px-6 py-4 border-b border-gray-200">
                            <div class="w-11 h-11 bg-gray-200 rounded-md"><img class="w-11 h-11 object-cover" src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->title }}"></div>
                        </td>
                        <td class="px-6 py-4 border-b border-gray-200 font-medium">{{ $category->title }}</td>
                        <td class="px-6 py-4 border-b border-gray-200 text-gray-500 tracking-wide">{{ $category->description }}</td>
                        <td class="px-6 py-4 border-b border-gray-200">
                            <div class="flex space-x-2">
                              <a href="{{ route("categories.show", $category) }}">
                                  <button class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-eye"></i>
                                </button>
                              </a> 
                               <a href="{{ route("categories.edit" , $category) }}">
                                 <button class="text-yellow-500 hover:text-yellow-700">
                                    <i class="fas fa-edit"></i>
                                </button>
                               </a>
                               <form action="{{ route("categories.destroy" , $category) }}" method="POST">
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
                <td class="text-gray-600 text-end pt-2 pb-2" colspan="3" >no results</td>
            </tr>
                    @endforelse
                    
                </tbody>
            </table>
        </div>
@endsection