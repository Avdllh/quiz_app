@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Available Quizzes</h1>
    <p>Welcome, {{ auth()->user()->name }} 👨‍🎓</p>
</div>
@endsection
