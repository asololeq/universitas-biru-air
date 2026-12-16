<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request)
    {
        $programs = StudyProgram::query()
            ->when($request->search, fn($q, $s) => $q->whereLike('nama', "%{$s}%"))
            ->orderBy('urutan')
            ->paginate(10);
        return view('admin.study-programs.index', compact('programs'));
    }

    public function create() { return view('admin.study-programs.create'); }

    public function store(StudyProgramRequest $request)
    {
        StudyProgram::create($request->validated());
        return redirect()->route('admin.study-programs.index');
    }

    public function edit(StudyProgram $studyProgram) { return view('admin.study-programs.edit', compact('studyProgram')); }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram)
    {
        $studyProgram->update($request->validated());
        return redirect()->route('admin.study-programs.index');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $studyProgram->delete();
        return redirect()->route('admin.study-programs.index');
    }
}
