@extends('layouts.app')
@section("title" , "Add duration")
@section("content")
<form action="{{ route("durations.store") }}" method="POST" class="space-y-6" >
    @csrf
    @include('durations._form' , ['submitbuttontext' => 'Add duration'])
</form>
@endsection