@extends('layouts.app')

@section('title', 'Absensi Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Absensi Saya</h2>
        <a href="{{ route('guru.absences.create') }}" class="btn btn-primary">Tambah Absensi</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Guru</th>
                <th>Jam Pelajaran</th>
                <th>Alasan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($absences as $absence)
                <tr>
                    <td>{{ $absence->date }}</td>
                    <td>{{ $absence->teacher->name }}</td>
                    <td>
                        @foreach ($absence->maskToPeriods() as $period)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" value="{{ $period }}" checked disabled>
                                <label class="form-check-label">Periode {{ $period }}</label>
                            </div>
                        @endforeach
                    </td>
                    <td>{{ $absence->reason }}</td>
                    <td>
                        <a href="{{ route('guru.absences.show', $absence->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('guru.absences.edit', $absence->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
