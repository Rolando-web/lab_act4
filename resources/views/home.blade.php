@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Welcome, {{ Auth::user()->name }}!</h2>
    <p>You are logged in.</p>
    <a href="{{ route('logout') }}">
        <button>Logout</button>
    </a>
</div>
@endsection
