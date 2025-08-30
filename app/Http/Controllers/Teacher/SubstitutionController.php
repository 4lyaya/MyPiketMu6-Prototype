<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Substitution;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SubstitutionController extends Controller
{
    public function index()
    {
        $subs = Substitution::with(['absentTeacher', 'substituteTeacher', 'class'])->get();
        return view('teacher.substitutions.index', compact('subs'));
    }

    public function create()
    {
        return view('teacher.substitutions.create');
    }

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

        return redirect()->route('guru.substitutions.index')
            ->with('success', 'Data pengganti berhasil ditambahkan.');
    }

    public function show($id)
    {
        $substitution = Substitution::with(['absentTeacher', 'substituteTeacher', 'class'])
            ->findOrFail($id);

        return view('teacher.substitutions.show', compact('substitution'));
    }

    public function edit($id)
    {
        $substitution = Substitution::findOrFail($id);
        return view('teacher.substitutions.edit', compact('substitution'));
    }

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

        return redirect()->route('guru.substitutions.index')
            ->with('success', 'Data pengganti berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $substitution = Substitution::findOrFail($id);
        $substitution->delete();

        return redirect()->route('guru.substitutions.index')
            ->with('success', 'Data pengganti berhasil dihapus.');
    }
}
