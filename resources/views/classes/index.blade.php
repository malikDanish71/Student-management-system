@extends('layouts.app')

@section('title', 'Classes & Sections')
@section('header', 'Classes & Sections')
@section('subheader', 'Organize grades, sections, capacity, and assigned class teachers')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <!-- List -->
    <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4 content-start">
        @forelse($classes as $cls)
            <div class="card p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <a href="{{ route('classes.show', $cls) }}" class="text-lg font-bold text-slate-900 hover:text-indigo-600">{{ $cls->full_name }}</a>
                        <p class="text-xs text-slate-500">{{ $cls->academic_year }}</p>
                    </div>
                    <span class="rounded-full bg-indigo-50 text-indigo-700 px-2.5 py-0.5 text-xs font-bold">{{ $cls->students_count }} / {{ $cls->capacity }}</span>
                </div>
                <div class="mt-4 text-xs text-slate-600 space-y-1">
                    <div><strong>Class Teacher:</strong> {{ $cls->teacher?->name ?? 'Unassigned' }}</div>
                    <div><strong>Subjects:</strong> {{ $cls->subjects_count }}</div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('classes.show', $cls) }}" class="text-xs font-semibold text-indigo-600 hover:underline">View Roster &rarr;</a>
                    <form method="POST" action="{{ route('classes.destroy', $cls) }}" onsubmit="return confirm('Delete this class?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 card p-10 text-center text-sm text-slate-400">No classes created yet.</div>
        @endforelse
    </div>

    <!-- Add Form -->
    <div class="card p-6 h-fit">
        <h2 class="text-base font-bold text-slate-900 mb-4">Create New Class</h2>
        <form method="POST" action="{{ route('classes.store') }}" class="space-y-4">
            @csrf
            <div><label class="form-label">Class Name *</label><input type="text" name="name" placeholder="Grade 11" required class="form-input"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Section *</label><input type="text" name="section" value="A" required class="form-input"></div>
                <div><label class="form-label">Capacity *</label><input type="number" name="capacity" value="35" min="1" required class="form-input"></div>
            </div>
            <div><label class="form-label">Academic Year *</label><input type="text" name="academic_year" value="2026-2027" required class="form-input"></div>
            <div>
                <label class="form-label">Class Teacher</label>
                <select name="teacher_id" class="form-input">
                    <option value="">Unassigned</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary w-full">Create Class</button>
        </form>
    </div>
</div>
@endsection
