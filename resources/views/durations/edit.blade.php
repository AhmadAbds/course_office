@extends('layouts.app')
@section("title" , "Add duration")
@section("content")
<form action="{{ route("durations.update" , $duration) }}" method="POST" class="space-y-6" >
    @csrf
    @method("PUT")
    @include('durations._form' , ['submitbuttontext' => 'Edit duration'])
</form>
@endsection