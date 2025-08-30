<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    /**
     * Tampilkan semua data absence (halaman index).
     */
    public function index()
    {
        $absences = Absence::with(['teacher', 'substitutions'])->get();
        return view('absences.index', compact('absences'));
    }

    /**
     * Tampilkan form create.
     */
    public function create()
    {
        return view('absences.create');
    }

    /**
     * Simpan data absence baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'date' => 'required|date',
            'periods' => 'required|array',
            'reason' => 'nullable|string|max:255',
        ]);

        // Ubah array periods ke bitmask
        $validated['periods_mask'] = Absence::periodsToMask($validated['periods']);
        unset($validated['periods']);

        Absence::create($validated);

        return redirect()->route('absences.index')
            ->with('success', 'Absensi berhasil dicatat.');
    }

    /**
     * Detail absence tertentu.
     */
    public function show($id)
    {
        $absence = Absence::with(['teacher', 'substitutions'])->findOrFail($id);
        return view('absences.show', compact('absence'));
    }

    /**
     * Tampilkan form edit.
     */
    public function edit($id)
    {
        $absence = Absence::findOrFail($id);
        return view('absences.edit', compact('absence'));
    }

    /**
     * Update data absence.
     */
    public function update(Request $request, $id)
    {
        $absence = Absence::findOrFail($id);

        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'date' => 'required|date',
            'periods' => 'required|array',
            'reason' => 'nullable|string|max:255',
        ]);

        $validated['periods_mask'] = Absence::periodsToMask($validated['periods']);
        unset($validated['periods']);

        $absence->update($validated);

        return redirect()->route('absences.index')
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    /**
     * Hapus data absence.
     */
    public function destroy($id)
    {
        $absence = Absence::findOrFail($id);
        $absence->delete();

        return redirect()->route('absences.index')
            ->with('success', 'Absensi berhasil dihapus.');
    }
}
