<?php

namespace App\Http\Controllers;

use App\Models\Substitution;
use Illuminate\Http\Request;

class SubstitutionController extends Controller
{
    /**
     * Tampilkan semua data pengganti guru.
     */
    public function index()
    {
        $subs = Substitution::with(['absentTeacher', 'substituteTeacher', 'class'])->get();
        return view('substitutions.index', compact('subs'));
    }

    /**
     * Form tambah data pengganti baru.
     */
    public function create()
    {
        return view('substitutions.create');
    }

    /**
     * Simpan data pengganti baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'absent_teacher_id' => 'required|exists:teachers,id',
            'substitute_teacher_id' => 'required|exists:teachers,id|different:absent_teacher_id',
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'periods' => 'required|array|min:1',
            'periods.*' => 'integer|min:1|max:10',
        ]);

        $validated['periods_mask'] = Substitution::periodsToMask($validated['periods']);
        unset($validated['periods']);

        Substitution::create($validated);

        return redirect()->route('substitutions.index')
            ->with('success', 'Data pengganti berhasil ditambahkan.');
    }

    /**
     * Detail satu data substitution.
     */
    public function show($id)
    {
        $substitution = Substitution::with(['absentTeacher', 'substituteTeacher', 'class'])
            ->findOrFail($id);

        return view('substitutions.show', compact('substitution'));
    }

    /**
     * Form edit substitution.
     */
    public function edit($id)
    {
        $substitution = Substitution::findOrFail($id);
        return view('substitutions.edit', compact('substitution'));
    }

    /**
     * Update data substitution.
     */
    public function update(Request $request, $id)
    {
        $substitution = Substitution::findOrFail($id);

        $validated = $request->validate([
            'absent_teacher_id' => 'required|exists:teachers,id',
            'substitute_teacher_id' => 'required|exists:teachers,id|different:absent_teacher_id',
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'periods' => 'required|array|min:1',
            'periods.*' => 'integer|min:1|max:10',
        ]);

        $validated['periods_mask'] = Substitution::periodsToMask($validated['periods']);
        unset($validated['periods']);

        $substitution->update($validated);

        return redirect()->route('substitutions.index')
            ->with('success', 'Data pengganti berhasil diperbarui.');
    }

    /**
     * Hapus data substitution.
     */
    public function destroy($id)
    {
        $substitution = Substitution::findOrFail($id);
        $substitution->delete();

        return redirect()->route('substitutions.index')
            ->with('success', 'Data pengganti berhasil dihapus.');
    }
}
