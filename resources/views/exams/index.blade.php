@extends('layouts.app')

@section('title', 'Exams')
@section('header', 'Exams & Assessments')
@section('subheader', 'Schedule exams and control result publishing status')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        @forelse($exams as $exam)
            <div class="card p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">{{ $exam->name }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $exam->academic_year }} &bull;
                            {{ $exam->start_date?->format('M d, Y') ?? 'TBA' }} to {{ $exam->end_date?->format('M d, Y') ?? 'TBA' }} &bull;
                            {{ $exam->marks_count }} mark entries
                        </p>
                        @if($exam->description)
                            <p class="text-sm text-slate-600 mt-2">{{ $exam->description }}</p>
                        @endif
                    </div>
                    <x-status-badge :status="$exam->status" />
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex gap-2">
                        <a href="{{ route('marks.index', ['exam_id' => $exam->id]) }}" class="rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1.5 text-xs font-semibold">Enter Marks</a>
                        <a href="{{ route('marks.results', ['exam_id' => $exam->id]) }}" class="rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 px-3 py-1.5 text-xs font-semibold">View Results</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <form method="POST" action="{{ route('exams.update', $exam) }}" class="flex items-center gap-1.5">
                            @csrf @method('PUT')
                            <input type="hidden" name="name" value="{{ $exam->name }}">
                            <input type="hidden" name="academic_year" value="{{ $exam->academic_year }}">
                            <input type="hidden" name="start_date" value="{{ $exam->start_date?->format('Y-m-d') }}">
                            <input type="hidden" name="end_date" value="{{ $exam->end_date?->format('Y-m-d') }}">
                            <input type="hidden" name="description" value="{{ $exam->description }}">
                            <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-medium">
                                <option value="upcoming" @selected($exam->status === 'upcoming')>Upcoming</option>
                                <option value="ongoing" @selected($exam->status === 'ongoing')>Ongoing</option>
                                <option value="published" @selected($exam->status === 'published')>Published</option>
                            </select>
                        </form>
                        <form method="POST" action="{{ route('exams.destroy', $exam) }}" onsubmit="return confirm('Delete this exam and all its marks?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-10 text-center text-sm text-slate-400">No exams created yet.</div>
        @endforelse
    </div>

    <div class="card p-6 h-fit">
        <h2 class="text-base font-bold text-slate-900 mb-4">Create New Exam</h2>
        <form method="POST" action="{{ route('exams.store') }}" class="space-y-4">
            @csrf
            <div><label class="form-label">Exam Name *</label><input type="text" name="name" placeholder="Spring Mid-Term" required class="form-input"></div>
            <div><label class="form-label">Academic Year *</label><input type="text" name="academic_year" value="2026-2027" required class="form-input"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-input"></div>
                <div><label class="form-label">End Date</label><input type="date" name="end_date" class="form-input"></div>
            </div>
            <div>
                <label class="form-label">Status *</label>
                <select name="status" required class="form-input">
                    <option value="upcoming">Upcoming</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="published">Published</option>
                </select>
            </div>
            <div><label class="form-label">Description</label><textarea name="description" rows="2" class="form-input"></textarea></div>
            <button type="submit" class="btn-primary w-full">Create Exam</button>
        </form>
    </div>
</div>
@endsection
