@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Login</h2>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
        @error('email') <span>{{ $message }}</span> @enderror

        <input type="password" name="password" placeholder="Password">
        @error('password') <span>{{ $message }}</span> @enderror

        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="{{ route('register.form') }}">Register here</a></p>
</div>
@endsection
