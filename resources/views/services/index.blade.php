@extends('layouts.app')
@section("title" , "services-table")
@section("content")
 <div class="flex justify-between" >
          <div>
              <h1 class="text-2xl font-bold text-gray-800 mb-2">Services</h1>
        <p class="text-gray-600 mb-6">Manage your sercices</p>
          </div>
        
        <div class="mb-4 flex gap-4 ">
           <a href="{{ route("services.create") }}">
             <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center ">
                <i class="fas fa-plus mr-2"></i>
                Add Service
            </button>
           </a>
           <a href="{{ route("services.trash") }}">
             <button class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-md flex items-center ">
                <i class="fas fa-plus mr-2"></i>
                Trash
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
                    @forelse ( $services as $service )
                        <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 border-b border-gray-200">{{ $service->id }}</td>
                        <td class="px-6 py-4 border-b border-gray-200">
                            <div class="w-11 h-11 bg-gray-200 rounded-md"><img class="w-11 h-11 object-cover" src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}"></div>
                        </td>
                        <td class="px-6 py-4 border-b border-gray-200 font-medium">{{ $service->title }}</td>
                        <td class="px-6 py-4 border-b border-gray-200 text-gray-500 tracking-wide">{{ $service->description }}</td>
                        <td class="px-6 py-4 border-b border-gray-200">
                            <div class="flex space-x-2">
                              <a href="{{ route("services.show", $service) }}">
                                  <button class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-eye"></i>
                                </button>
                              </a> 
                               <a href="{{ route("services.edit" , $service) }}">
                                 <button class="text-yellow-500 hover:text-yellow-700">
                                    <i class="fas fa-edit"></i>
                                </button>
                               </a>
                               <form action="{{ route("services.destroy" , $service) }}" method="POST">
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