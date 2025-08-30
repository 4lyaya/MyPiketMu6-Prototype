@extends('layouts.app')

@section('title', 'Tambah Substitusi')

@section('content')
    <h2>Tambah Substitusi</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.substitutions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Guru Absen</label>
            <select name="absent_teacher_id" class="form-select" required>
                @foreach (App\Models\Teacher::all() as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Guru Pengganti</label>
            <select name="substitute_teacher_id" class="form-select" required>
                @foreach (App\Models\Teacher::all() as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="class_id" class="form-select" required>
                @foreach (App\Models\SchoolClass::all() as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Periode (pilih lebih dari 1)</label>
            <select name="periods[]" class="form-select" multiple required>
                @for ($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}">Periode {{ $i }}</option>
                @endfor
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('guru.substitutions.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
