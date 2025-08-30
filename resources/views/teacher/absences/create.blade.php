@extends('layouts.app')

@section('title', 'Tambah Absensi')

@section('content')
    <h2>Tambah Absensi</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.absences.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="teacher_id" class="form-label">Pilih Guru</label>
            <select name="teacher_id" class="form-select" required>
                <option value="">-- Pilih Guru --</option>
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Periode (pilih lebih dari 1)</label>
            <div class="d-flex flex-wrap">
                @for ($i = 1; $i <= 10; $i++)
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="periods[]" id="periode{{ $i }}"
                            value="{{ $i }}">
                        <label class="form-check-label" for="periode{{ $i }}">Periode {{ $i }}</label>
                    </div>
                @endfor
            </div>
        </div>

        <div class="mb-3">
            <label for="reason" class="form-label">Alasan</label>
            <select name="reason" class="form-select">
                <option value="">-- Pilih Alasan --</option>
                <option value="alpha">Alpha</option>
                <option value="sakit">Sakit</option>
                <option value="izin">Izin</option>
                <option value="tugas_sekolah">Tugas Sekolah</option>
                <option value="terlambat">Terlambat</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('guru.absences.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
