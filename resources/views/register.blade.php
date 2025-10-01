@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Register</h2>
    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <input type="text" name="name" placeholder="Name" value="{{ old('name') }}">
        @error('name') <span>{{ $message }}</span> @enderror

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
        @error('email') <span>{{ $message }}</span> @enderror

        <input type="password" name="password" placeholder="Password">
        @error('password') <span>{{ $message }}</span> @enderror

        <input type="password" name="password_confirmation" placeholder="Confirm Password">

        <button type="submit">Register</button>
         <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
    </form>
</div>
@endsection
