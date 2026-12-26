<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with(['teacher'])
            ->withCount(['students', 'subjects'])
            ->orderBy('name')
            ->orderBy('section')
            ->get();

        $teachers = User::where('role', 'teacher')->where('is_active', true)->orderBy('name')->get();

        return view('classes.index', compact('classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'section' => ['required', 'string', 'max:20'],
            'academic_year' => ['required', 'string', 'max:20'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        $exists = SchoolClass::where('name', $validated['name'])
            ->where('section', $validated['section'])
            ->where('academic_year', $validated['academic_year'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'That class, section, and academic year already exists.');
        }

        SchoolClass::create($validated);

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function show(SchoolClass $schoolClass)
    {
        $schoolClass->load([
            'teacher',
            'subjects.teacher',
            'students.user',
        ]);

        return view('classes.show', compact('schoolClass'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'section' => ['required', 'string', 'max:20'],
            'academic_year' => ['required', 'string', 'max:20'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        $schoolClass->update($validated);

        return redirect()->route('classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        if ($schoolClass->students()->exists()) {
            return back()->with('error', 'Cannot delete a class that still has enrolled students.');
        }

        $schoolClass->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }
}
