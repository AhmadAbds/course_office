@extends('layouts.app')
@section("content")
<form action="{{ route('courses.update' , $course) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method("PUT")
    @include('courses._form' , ['submitbuttontext'=> 'update course'])
</form>
@endsection