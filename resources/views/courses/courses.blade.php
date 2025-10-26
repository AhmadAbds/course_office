@extends('layouts.root')
@section("title" , "courses")
@section("content")
<!-- شريط التنقل -->
    <nav class="bg-white shadow-md py-4 px-6">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2 space-x-reverse">
                <i class="fas fa-graduation-cap text-indigo-600 text-2xl"></i>
                <span class="text-xl font-bold text-gray-800">Course Office</span>
            </div>
            <div class="flex gap-4">
                <a href="{{ route("welcome") }}" class="text-gray-600 hover:text-indigo-600 transition duration-300">home</a>
                <a href="#" class="text-gray-600 hover:text-indigo-600 transition duration-300">Contact us</a>
            </div>
        </div>
    </nav>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Available courses</h1>
    
    <!-- نموذج البحث -->
    <form action="{{ route("courses.student") }}" method="GET" class="mb-8 bg-white p-6 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Search by title</label>
                <input type="text" id="title" name="title" placeholder="Search by course name" 
                       value="{{ request('title') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Categories</label>
                <select name="category_id" id="category_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition duration-300 flex items-center justify-center gap-2">
                    <i class="fas fa-search ml-2"></i>
                 search
                </button>
            </div>
        </div>
        
        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-3">Cities</label>
            <div class="flex flex-wrap gap-3">
                @foreach($cities as $city)
                    <label class="inline-flex items-center bg-gray-100 hover:bg-gray-200 rounded-full px-4 py-2 cursor-pointer transition duration-300">
                        <input type="checkbox" name="cities[]" 
                               value="{{ $city->id }}"
                               {{ in_array($city->id, (array)request('cities')) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="mr-2 text-sm">{{ $city->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </form>

    <!-- عرض الكورسات على شكل بطاقات -->
    @if($courses->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 p-4">
            @foreach($courses as $course)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <!-- صورة الكورس -->
                    <div class="h-48 bg-gray-200 relative">
                        @if($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" 
                                 alt="{{ $course->title }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-r from-blue-500 to-purple-600">
                                <i class="fas fa-graduation-cap text-white text-5xl"></i></div>
                        @endif
                        <div class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-semibold px-2 py-1 rounded">
                            {{ $course->category->title }}
                        </div>
                    </div>
                    
                    <!-- محتوى البطاقة -->
                    <div class="p-4">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2">{{ $course->title }}</h3>
                        
                        <div class="flex gap-1 items-center text-gray-600 mb-3">
                            <i class="fas fa-user-tie text-blue-500 ml-2"></i>
                            <span class="text-sm">{{ $course->teacher->name }}</span>
                        </div>
                        
                        <div class="flex gap-1 items-center text-gray-600 mb-3">
                            <i class="fas fa-clock text-green-500 ml-2"></i>
                            <span class="text-sm">{{ $course->duration->form }} - {{ $course->duration->to }}</span>
                        </div>
                        
                        <div class="mb-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($course->cities as $city)
                                    <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded-full">
                                        {{ $city->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <div class="text-lg font-bold text-blue-600">
                                {{ $course->price }} {{ $course->currency }}
                            </div>
                            <a href="{{ route('courses.show', $course) }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-300">
                                <span>View details</span>
                               
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
       
    @else
        <!-- حالة عدم وجود نتائج -->
        <div class="text-center py-12">
            <div class="bg-white rounded-xl shadow-md p-8 max-w-md mx-auto">
                <i class="fas fa-search text-gray-400 text-5xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700 mb-2">no results</h3>
                <p class="text-gray-500 mb-6">We did not find any courses that match your search criteria.</p>
                <a href="{{ route('courses.student') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition duration-300 inline-flex items-center">
                    <i class="fas fa-redo mr-2"></i>
                  View all courses
                </a>
            </div>
        </div>
    @endif
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection