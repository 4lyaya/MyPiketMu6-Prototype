@extends('layouts.app')

@section('title', 'Substitusi Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Substitusi Saya</h2>
        <a href="{{ route('guru.substitutions.create') }}" class="btn btn-primary">Tambah Substitusi</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Guru Absen</th>
                <th>Guru Pengganti</th>
                <th>Kelas</th>
                <th>Periode</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subs as $sub)
                <tr>
                    <td>{{ $sub->date }}</td>
                    <td>{{ $sub->absentTeacher->name }}</td>
                    <td>{{ $sub->substituteTeacher->name }}</td>
                    <td>{{ $sub->class->name }}</td>
                    <td>{{ implode(', ', $sub->periodsArray()) }}</td>
                    <td>
                        <a href="{{ route('guru.substitutions.show', $sub->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('guru.substitutions.edit', $sub->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('guru.substitutions.destroy', $sub->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
