@extends('layouts.app')

@section('title', 'Enter Marks')
@section('header', 'Enter Exam Marks')
@section('subheader', 'Grades and pass/fail statuses are calculated automatically on save')

@section('header-actions')
    <a href="{{ route('marks.results') }}" class="btn-secondary text-xs">View Results Sheet</a>
@endsection

@section('content')
<div class="card p-4 mb-6">
    <form method="GET" action="{{ route('marks.index') }}" class="grid sm:grid-cols-4 gap-3 items-end">
        <div>
            <label class="form-label">Exam</label>
            <select name="exam_id" class="form-input" onchange="this.form.submit()">
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" @selected($selectedExamId == $exam->id)>{{ $exam->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Class</label>
            <select name="school_class_id" class="form-input" onchange="this.form.submit()">
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" @selected($selectedClassId == $cls->id)>{{ $cls->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Subject</label>
            <select name="subject_id" class="form-input" onchange="this.form.submit()">
                @foreach($subjects as $sub)
                    <option value="{{ $sub->id }}" @selected($selectedSubjectId == $sub->id)>{{ $sub->name }} ({{ $sub->max_marks }})</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-secondary">Load Students</button>
    </form>
</div>

@if($selectedSubject && $students->isNotEmpty())
    <form method="POST" action="{{ route('marks.store') }}" class="card overflow-hidden">
        @csrf
        <input type="hidden" name="exam_id" value="{{ $selectedExamId }}">
        <input type="hidden" name="school_class_id" value="{{ $selectedClassId }}">
        <input type="hidden" name="subject_id" value="{{ $selectedSubjectId }}">

        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70">
            <h2 class="text-base font-bold text-slate-900">{{ $selectedSubject->name }} — Max Marks: {{ $selectedSubject->max_marks }} (Passing: {{ $selectedSubject->passing_marks }})</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="table-th">Roll No</th>
                        <th class="table-th">Student</th>
                        <th class="table-th w-40">Marks Obtained</th>
                        <th class="table-th">Current Grade</th>
                        <th class="table-th">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($students as $student)
                        @php $m = $existingMarks->get($student->id); @endphp
                        <tr>
                            <td class="table-td font-mono text-xs font-bold">{{ $student->roll_number }}</td>
                            <td class="table-td font-medium text-slate-900">{{ $student->user->name }}</td>
                            <td class="table-td">
                                <input type="number" step="0.5" min="0" max="{{ $selectedSubject->max_marks }}" name="marks[{{ $student->id }}][marks_obtained]" value="{{ $m?->marks_obtained }}" placeholder="0 - {{ $selectedSubject->max_marks }}" class="form-input py-1.5">
                            </td>
                            <td class="table-td">
                                @if($m)
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $m->grade === 'F' ? 'bg-rose-50 text-rose-700' : 'bg-indigo-50 text-indigo-700' }}">{{ $m->grade }}</span>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="table-td">
                                <input type="text" name="marks[{{ $student->id }}][remarks]" value="{{ $m?->remarks }}" placeholder="Optional comment" class="form-input py-1.5 text-xs">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 flex justify-end bg-slate-50/50">
            <button type="submit" class="btn-primary">Save Marks</button>
        </div>
    </form>
@else
    <div class="card p-10 text-center text-sm text-slate-400">Select an exam, class, and subject with active students.</div>
@endif
@endsection
