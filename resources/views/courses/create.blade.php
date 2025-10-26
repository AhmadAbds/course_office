@extends('layouts.app')
@section("content")
<form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @include('courses._form' , ['submitbuttontext'=> 'create course'])
</form>
@endsection