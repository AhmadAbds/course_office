@extends('layouts.root')
@section("title", "Show Course - {{ $course->title }}")
@section("content")
<div class="max-w-4xl mx-auto px-4 py-8">
    <!-- زر العودة -->
    <a href="{{  route("courses.student")}}" class="inline-flex items-center mb-6 text-indigo-600 hover:text-indigo-800 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
        Back 
    </a>

    <!-- عنوان الدورة -->
    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $course->title }}</h1>

    <!-- وصف الدورة -->
    <div class="prose max-w-none text-gray-700 leading-relaxed mb-6">
        <p class="whitespace-pre-line">{{ $course->description }}</p>
    </div>

    <!-- صورة الدورة -->
    <div class="mb-6 rounded-lg overflow-hidden shadow-lg">
        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}" class="w-full">
    </div>

    <!-- معلومات الدورة -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Course Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" >
            <!-- السعر -->
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                </svg>
                <span class="text-gray-700">Price: <strong>{{ $course->price }} {{ $course->currency }}</strong></span>
            </div>

            <!-- الفئة -->
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
                <span class="text-gray-700">Category: <strong>{{ $course->category->title }}</strong></span>
            </div>

            <!-- المدة -->
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                </svg>
                <span class="text-gray-700">Duration: <strong>{{ date('H:i' ,strtotime($course->duration->form))}}/{{ date('H:i' ,strtotime($course->duration->to))  }}</strong></span>
            </div>

            <!-- المدرب -->
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                <span class="text-gray-700">Teacher: <strong>{{ $course->teacher->name }}</strong></span>
            </div>
        </div>
        <div class="w-full flex justify-end mt-1">
            <img class="w-20 h-20 object-cover rounded-[50%]" src="{{ asset('storage/' . $course->teacher->image) }}" alt="">
        </div>
    </div>

    <!-- المدن المتاحة -->
    @if($course->cities->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Available Cities</h2>
        <div class="flex flex-wrap gap-2">
            @foreach($course->cities as $city)
                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                    {{ $city->name }}
                </span>
            @endforeach
        </div>
    </div>
    @endif

    <!-- تاريخ الإنشاء -->
    <div class="mt-8 pt-6 border-t border-gray-200 text-sm text-gray-500">
        <p>Created: {{ $course->created_at->format('d M Y') }}</p>
        <p>Last Updated: {{ $course->updated_at->format('d M Y') }}</p>
    </div>
</div>
@endsection