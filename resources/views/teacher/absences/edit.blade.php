@extends('layouts.app')

@section('title', 'Edit Absensi')

@section('content')
    <h2>Edit Absensi</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.absences.update', $absence->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Pilih Guru --}}
        <div class="mb-3">
            <label for="teacher_id" class="form-label">Pilih Guru</label>
            <select name="teacher_id" class="form-select" required>
                <option value="">-- Pilih Guru --</option>
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $absence->teacher_id == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal --}}
        <div class="mb-3">
            <label for="date" class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ $absence->date }}" required>
        </div>

        {{-- Periode --}}
        <div class="mb-3">
            <label class="form-label">Periode (pilih lebih dari 1)</label>
            <div class="d-flex flex-wrap">
                @foreach ($absence->maskToPeriods() as $selected)
                    <input type="hidden" name="periods[]" value="{{ $selected }}">
                @endforeach
                @for ($i = 1; $i <= 10; $i++)
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="periods[]" id="periode{{ $i }}"
                            value="{{ $i }}" {{ in_array($i, $absence->maskToPeriods()) ? 'checked' : '' }}>
                        <label class="form-check-label" for="periode{{ $i }}">Periode
                            {{ $i }}</label>
                    </div>
                @endfor
            </div>
        </div>

        {{-- Alasan --}}
        <div class="mb-3">
            <label for="reason" class="form-label">Alasan</label>
            <select name="reason" class="form-select">
                <option value="">-- Pilih Alasan --</option>
                @foreach (['alpha', 'sakit', 'izin', 'tugas_sekolah', 'terlambat'] as $reason)
                    <option value="{{ $reason }}" {{ $absence->reason == $reason ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $reason)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('guru.absences.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
