@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1 class="text-2xl font-bold">Welcome to Verified Jobs</h1>
    <p>Find jobs and test your skills.</p>
    <a href="{{ route('jobs') }}" class="text-blue-500 underline">Browse Jobs</a>
@endsection