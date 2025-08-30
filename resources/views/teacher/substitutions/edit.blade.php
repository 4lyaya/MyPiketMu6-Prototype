@extends('layouts.app')

@section('title', 'Edit Substitusi')

@section('content')
    <h2>Edit Substitusi</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.substitutions.update', $substitution->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Guru Absen</label>
            <select name="absent_teacher_id" class="form-select" required>
                @foreach (App\Models\Teacher::all() as $teacher)
                    <option value="{{ $teacher->id }}"
                        {{ $teacher->id == $substitution->absent_teacher_id ? 'selected' : '' }}>{{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Guru Pengganti</label>
            <select name="substitute_teacher_id" class="form-select" required>
                @foreach (App\Models\Teacher::all() as $teacher)
                    <option value="{{ $teacher->id }}"
                        {{ $teacher->id == $substitution->substitute_teacher_id ? 'selected' : '' }}>{{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="class_id" class="form-select" required>
                @foreach (App\Models\SchoolClass::all() as $class)
                    <option value="{{ $class->id }}" {{ $class->id == $substitution->class_id ? 'selected' : '' }}>
                        {{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ $substitution->date }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Periode</label>
            <select name="periods[]" class="form-select" multiple required>
                @for ($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}"
                        {{ in_array($i, $substitution->periodsArray()) ? 'selected' : '' }}>Periode {{ $i }}
                    </option>
                @endfor
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('guru.substitutions.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
