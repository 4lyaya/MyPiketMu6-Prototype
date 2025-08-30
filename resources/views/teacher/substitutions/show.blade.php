@extends('layouts.app')

@section('title', 'Detail Substitusi')

@section('content')
    <h2>Detail Substitusi</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Tanggal:</strong> {{ $substitution->date }}</p>
            <p><strong>Guru Absen:</strong> {{ $substitution->absentTeacher->name }}</p>
            <p><strong>Guru Pengganti:</strong> {{ $substitution->substituteTeacher->name }}</p>
            <p><strong>Kelas:</strong> {{ $substitution->class->name }}</p>
            <p><strong>Periode:</strong> {{ implode(', ', $substitution->periodsArray()) }}</p>
        </div>
    </div>

    <a href="{{ route('guru.substitutions.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    <a href="{{ route('guru.substitutions.edit', $substitution->id) }}" class="btn btn-warning mt-3">Edit</a>
    <form action="{{ route('guru.substitutions.destroy', $substitution->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger mt-3" onclick="return confirm('Yakin hapus?')">Hapus</button>
    </form>
@endsection
