@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ session('message') ?? 'Registration successful!' }}</h2>
    <a href="{{ route('login') }}">
        <button>Go to Login</button>
    </a>
</div>
@endsection
