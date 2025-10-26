@extends('layouts.app')
@section("title" , "teachers-table")
@section("content")
 <div class="flex justify-between" >
          <div>
              <h1 class="text-2xl font-bold text-gray-800 mb-2">Register</h1>
        <p class="text-gray-600 mb-6">Manage your Register</p>
          </div>
        
        <div class="mb-4">
            <a href="{{ route("register.create") }}">
             <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center ">
                <i class="fas fa-plus mr-2"></i>
                Add Register
            </button>
           </a> 
        </div>
        </div>

{{-- @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif --}}

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">First name</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Name</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Courses & Cities</th>
                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                   @forelse ($registers as $register)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 border-b border-gray-200">{{ $register->id }}</td>
                    <td class="px-6 py-4 border-b border-gray-200 font-medium">{{ $register->first_name }}</td>
                    <td class="px-6 py-4 border-b border-gray-200 font-medium">{{ $register->last_name }}</td>
                    <td class="px-6 py-4 border-b border-gray-200 font-medium">{{ $register->email }}</td>
                    <td class="px-6 py-4 border-b border-gray-200 font-medium">{{ $register->phone }}</td>
                    <td class="px-6 py-4 border-b border-gray-200 font-medium">
                        @if($register->courses->count() > 0)
                            @foreach($register->courses as $course)
                                <div class="mb-2 p-2 bg-gray-100 rounded">
                                    <div class="font-semibold text-blue-600">{{ $course->course_name }}</div>
                                    <div class="text-sm text-gray-600">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        {{ $course->city_name }}
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <span class="text-red-500 text-sm">No courses registered</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 border-b border-gray-200">
                         <div class="flex space-x-2">
                              <a href="{{ route('register.edit', $register->id) }}">
                                  <button class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </button>
                              </a> 
                               {{-- <a href="{{ route("courses.edit" , $course) }}">
                                 <button class="text-yellow-500 hover:text-yellow-700">
                                    <i class="fas fa-edit"></i>
                                     <i class="fas fa-eye"></i>
                                </button>
                               </a> --}}
                               <form action="{{ route('register.destroy', $register->id)  }}" method="POST">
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
                    <td class="text-gray-600 text-center py-4" colspan="7">No registrations found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection