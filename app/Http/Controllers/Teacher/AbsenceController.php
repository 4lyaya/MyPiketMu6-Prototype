<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Absence;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AbsenceController extends Controller
{
    public function index()
    {
        $absences = Absence::with(['teacher'])->get();
        return view('teacher.absences.index', compact('absences'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('teacher.absences.create', compact('teachers'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'date' => 'required|date',
            'periods' => 'required|array',
            'reason' => 'nullable|in:alpha,sakit,izin,tugas_sekolah,terlambat',
        ]);

        $validated['periods_mask'] = Absence::periodsToMask($validated['periods']);
        unset($validated['periods']);

        Absence::create($validated);

        return redirect()->route('guru.absences.index')
            ->with('success', 'Absensi berhasil dicatat.');
    }

    public function show($id)
    {
        $absence = Absence::with(['teacher'])->findOrFail($id);
        return view('teacher.absences.show', compact('absence'));
    }

    public function edit($id)
    {
        $absence = Absence::findOrFail($id);
        $teachers = Teacher::all();
        return view('teacher.absences.edit', compact('absence', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $absence = Absence::findOrFail($id);

        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'date' => 'required|date',
            'periods' => 'required|array',
            'reason' => 'nullable|in:alpha,sakit,izin,tugas_sekolah,terlambat',
        ]);

        $validated['periods_mask'] = Absence::periodsToMask($validated['periods']);
        unset($validated['periods']);

        $absence->update($validated);

        return redirect()->route('guru.absences.index')
            ->with('success', 'Absensi berhasil diperbarui.');
    }
}
