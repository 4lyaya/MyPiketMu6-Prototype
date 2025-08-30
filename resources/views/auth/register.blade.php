@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <h4 class="mb-3">Register</h4>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-success w-100">Register</button>
    </form>
    <p class="mt-3 text-center">
        Sudah punya akun? <a href="{{ route('login.form') }}">Login</a>
    </p>
@endsection
