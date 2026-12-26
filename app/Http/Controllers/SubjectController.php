<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with(['schoolClass', 'teacher']);

        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->school_class_id);
        }

        $subjects = $query->orderBy('school_class_id')->orderBy('name')->paginate(15)->withQueryString();
        $classes = SchoolClass::orderBy('name')->orderBy('section')->get();
        $teachers = User::where('role', 'teacher')->where('is_active', true)->orderBy('name')->get();

        return view('subjects.index', compact('subjects', 'classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30', 'unique:subjects,code'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'max_marks' => ['required', 'integer', 'min:10', 'max:500'],
            'passing_marks' => ['required', 'integer', 'min:1', 'lte:max_marks'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        Subject::create($validated);

        return redirect()->route('subjects.index')->with('success', 'Subject created successfully.');
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30', Rule::unique('subjects', 'code')->ignore($subject->id)],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'max_marks' => ['required', 'integer', 'min:10', 'max:500'],
            'passing_marks' => ['required', 'integer', 'min:1', 'lte:max_marks'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $subject->update($validated);

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully.');
    }
}
