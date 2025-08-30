<?php

namespace App\Http\Controllers\Admin;

use App\Models\Absence;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AbsenceController extends Controller
{
    public function index()
    {
        $absences = Absence::with(['teacher', 'substitutions'])->get();
        return view('admin.absences.index', compact('absences'));
    }

    public function create()
    {
        return view('admin.absences.create');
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

        return redirect()->route('admin.absences.index')
            ->with('success', 'Absensi berhasil dicatat.');
    }

    public function show($id)
    {
        $absence = Absence::with(['teacher', 'substitutions'])->findOrFail($id);
        return view('admin.absences.show', compact('absence'));
    }

    public function edit($id)
    {
        $absence = Absence::findOrFail($id);
        return view('admin.absences.edit', compact('absence'));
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

        return redirect()->route('admin.absences.index')
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $absence = Absence::findOrFail($id);
        $absence->delete();

        return redirect()->route('admin.absences.index')
            ->with('success', 'Absensi berhasil dihapus.');
    }
}
