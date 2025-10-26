@extends('layouts.app')
@section("title" , "trash-table")
@section("content")

    <div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Trash</h1>
        <p class="text-gray-600 mb-6">Manage your trash</p>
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
                    @forelse ( $trashedServices as $trashedService )
                        <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 border-b border-gray-200">{{ $trashedService->id }}</td>
                        <td class="px-6 py-4 border-b border-gray-200">
                            <div class="w-11 h-11 bg-gray-200 rounded-md"><img class="w-11 h-11 object-cover" src="{{ asset('storage/' . $trashedService->image) }}" alt="{{ $trashedService->title }}"></div>
                        </td>
                        <td class="px-6 py-4 border-b border-gray-200 font-medium">{{ $trashedService->title }}</td>
                        <td class="px-6 py-4 border-b border-gray-200 text-gray-500 tracking-wide">{{ $trashedService->description }}</td>
                        <td class="px-6 py-4 border-b border-gray-200">
                            <div class="flex space-x-2">
                              
                               <form action="{{ route("services.restore" , $trashedService->id) }}" method="POST">
                                @method("PATCH")
                                @csrf
                                 <button type="submit" class="text-green-500 hover:text-green-700" onclick="return confirm('Are you sure you want to delete?')">
                                    Restore
                                </button>
                               </form>
                               <form action="{{ route("services.force-delete" , $trashedService->id) }}" method="POST">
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