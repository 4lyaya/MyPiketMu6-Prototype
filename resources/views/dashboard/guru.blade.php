@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
    <h3>Dashboard Guru</h3>
    <p>Selamat datang, {{ Auth::user()->name }}!</p>
@endsection
