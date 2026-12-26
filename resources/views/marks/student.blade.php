@extends('layouts.app')

@section('title', 'My Marks & Results')
@section('header', 'My Marks & Results')
@section('subheader', 'View published exam results and print official report cards')

@section('content')
<div class="card p-4 mb-6 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('marks.index') }}" class="flex items-center gap-3">
        <label class="text-xs font-semibold uppercase text-slate-500">Exam:</label>
        <select name="exam_id" class="form-input w-64" onchange="this.form.submit()">
            @foreach($exams as $exam)
                <option value="{{ $exam->id }}" @selected($selectedExamId == $exam->id)>{{ $exam->name }} ({{ $exam->academic_year }})</option>
            @endforeach
        </select>
    </form>
    @if($student && $selectedExamId && $marks->isNotEmpty())
        <a href="{{ route('marks.report-card', [$student, $selectedExamId]) }}" class="btn-primary text-xs">Printable Report Card</a>
    @endif
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="table-th">Subject</th>
                    <th class="table-th">Marks Obtained</th>
                    <th class="table-th">Max Marks</th>
                    <th class="table-th">Percentage</th>
                    <th class="table-th">Grade</th>
                    <th class="table-th">Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($marks as $m)
                    <tr>
                        <td class="table-td font-semibold text-slate-900">{{ $m->subject?->name }}</td>
                        <td class="table-td font-semibold">{{ $m->marks_obtained }}</td>
                        <td class="table-td text-slate-500">{{ $m->max_marks }}</td>
                        <td class="table-td">{{ $m->percentage }}%</td>
                        <td class="table-td font-bold {{ $m->grade === 'F' ? 'text-rose-600' : 'text-indigo-700' }}">{{ $m->grade }}</td>
                        <td class="table-td text-slate-500">{{ $m->remarks ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-400">No published marks found for this exam.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
