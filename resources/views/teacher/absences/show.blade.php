@extends('layouts.app')

@section('title', 'Detail Absensi')

@section('content')
    <h2>Detail Absensi</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Tanggal:</strong> {{ $absence->date }}</p>
            <p><strong>Guru:</strong> {{ $absence->teacher->name }}</p>
            <p><strong>Jam Pelajaran:</strong></p>
            @foreach ($absence->maskToPeriods() as $period)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" value="{{ $period }}" checked disabled>
                    <label class="form-check-label">{{ $period }}</label>
                </div>
            @endforeach
            <p><strong>Alasan:</strong> {{ $absence->reason ?? '-' }}</p>
        </div>
    </div>

    <a href="{{ route('guru.absences.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    <a href="{{ route('guru.absences.edit', $absence->id) }}" class="btn btn-warning mt-3">Edit</a>
@endsection
