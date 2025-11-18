@extends('layouts.app')

@section('title', 'Test Result')

@section('content')
    <div class="max-w-xl mx-auto text-center">
        <h1 class="text-2xl font-bold mb-4">Your Score</h1>
        <p class="text-lg">You scored <strong>{{ $score }}</strong> out of 2</p>
        <a href="{{ route('skills.test') }}" class="text-blue-600 underline mt-4 inline-block">Try Again</a>
    </div>
@endsection