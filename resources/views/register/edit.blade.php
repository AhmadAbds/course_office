@extends('layouts.app')
@section("title", "تعديل تسجيل")
@section("content")
<form action="{{ route('register.update', $register->id) }}" method="POST" class="space-y-6">
    @csrf
    @method('PUT')
    
    <a href="{{ route('register.index') }}" class="text-sm font-medium inline-flex items-center mb-6 text-indigo-600 hover:text-indigo-800 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
      Back
    </a>

    {{-- البيانات الأساسية --}}
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Register</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700">first name</label>
                <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $register->first_name) }}" 
                       placeholder="أدخل الاسم الأول" required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('first_name')
                    <div class="mt-1 text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700">last name</label>
                <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $register->last_name) }}" 
                       placeholder="أدخل الاسم الأخير" required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('last_name')
                    <div class="mt-1 text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $register->email) }}" 
                       placeholder="أدخل البريد الإلكتروني" required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('email')
                    <div class="mt-1 text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">phone</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $register->phone) }}" 
                       placeholder="أدخل رقم الهاتف" required
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('phone')
                    <div class="mt-1 text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    {{-- اختيار الدورات والمدن --}}
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Choose courses and cities</h3>
        <p class="text-sm text-gray-600 mb-6">You can choose more than one course, specifying a city for each course</p>@if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-6">
            @foreach($courses as $course)
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-start mb-4">
                    <input type="checkbox" 
                           id="course_{{ $course->id }}" 
                           name="courses[]" 
                           value="{{ $course->id }}"
                           {{ in_array($course->id, old('courses', array_keys($currentCourses))) ? 'checked' : '' }}
                           class="mt-1 mr-3 focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <div class="flex-1">
                        <label for="course_{{ $course->id }}" class="block text-sm font-medium text-gray-700 cursor-pointer">
                            {{ $course->title }}
                        </label>
                        @if($course->description)
                        <p class="text-sm text-gray-600 mt-1">{{ $course->description }}</p>
                        @endif
                    </div>
                </div>

                {{-- مدن هذه الدورة --}}
                <div class="ml-7 mt-3 space-y-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">choose city for this course</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($course->cities as $city)
                        <div class="flex items-center">
                            <input type="radio" 
                                   id="city_{{ $course->id }}_{{ $city->id }}" 
                                   name="cities[{{ $course->id }}]" 
                                   value="{{ $city->id }}"
                                   {{ (old("cities.{$course->id}", $currentCourses[$course->id] ?? '') == $city->id) ? 'checked' : '' }}
                                   class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                            <label for="city_{{ $course->id }}_{{ $city->id }}" class="ml-2 block text-sm text-gray-700 cursor-pointer">
                                {{ $city->name }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($course->cities->isEmpty())
                    <p class="text-sm text-yellow-600">There are no cities available for this course currently</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @if($courses->isEmpty())
        <div class="text-center py-8">
            <p class="text-gray-500">There are no courses available currently</p>
        </div>
        @endif
    </div>

    <div class="pt-6">
        <button type="submit" class="inline-flex items-center gap-1 justify-center py-3 px-6 border border-transparent shadow-sm text-md font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <i class="fas fa-save ml-2"></i>
           update
        </button>
        
        <a href="{{ route('register.index') }}" class="mr-4 inline-flex justify-center py-3 px-6 border border-gray-300 shadow-sm text-md font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            cancel
        </a>
    </div>
</form>
@endsection