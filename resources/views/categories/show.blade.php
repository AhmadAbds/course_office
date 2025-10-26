@extends('layouts.root')
@section("title", "show category")
@section("content")
<div class="max-w-4xl mx-auto px-4 py-8">
    <a href="{{ route('categories.index') }}" class="inline-flex items-center mb-6 text-indigo-600 hover:text-indigo-800 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
       Back
    </a>
    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $category->title }}</h1>

    <div class="prose max-w-none text-gray-700 leading-relaxed">
        <p class="whitespace-pre-line">{{ $category->description }}</p>
    </div>
 
    <div class="mb-8 mt-6 rounded-lg overflow-hidden shadow-lg">
        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->title }}" class="w-full h-auto object-cover">
    </div>
    
    <div class="mt-8 pt-6 border-t border-gray-200 text-sm text-gray-500">
        <p>Date : {{ $category->created_at->format('d M Y') }}</p>
    </div>
</div>
@endsection