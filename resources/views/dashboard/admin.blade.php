@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <h3>Dashboard Admin</h3>
    <p>Selamat datang di panel admin, {{ Auth::user()->name }}!</p>
@endsection
