@extends('layouts.app')

@section('title', 'Results & Grades')
@section('header', 'Results & Merit Sheet')
@section('subheader', 'Class rankings, GPA calculations, and printable report cards')

@section('header-actions')
    <a href="{{ route('marks.export', ['exam_id' => $selectedExamId, 'school_class_id' => $selectedClassId]) }}" class="btn-secondary text-xs">Export CSV</a>
    <a href="{{ route('marks.index') }}" class="btn-primary text-xs">Enter Marks</a>
@endsection

@section('content')
<div class="card p-4 mb-6">
    <form method="GET" action="{{ route('marks.results') }}" class="grid sm:grid-cols-3 gap-3 items-end">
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
        <button type="submit" class="btn-secondary">View Results</button>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="table-th">Rank</th>
                    <th class="table-th">Student</th>
                    @foreach($subjects as $sub)
                        <th class="table-th text-center">{{ \Illuminate\Support\Str::limit($sub->name, 8, '') }}</th>
                    @endforeach
                    <th class="table-th text-right">Total</th>
                    <th class="table-th text-right">%</th>
                    <th class="table-th text-center">Grade / GPA</th>
                    <th class="table-th text-center">Result</th>
                    <th class="table-th text-right">Report</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rows as $idx => $row)
                    <tr class="hover:bg-slate-50/70">
                        <td class="table-td font-bold text-slate-500">#{{ $idx + 1 }}</td>
                        <td class="table-td whitespace-nowrap">
                            <a href="{{ route('students.show', $row->student) }}" class="font-semibold text-slate-900 hover:text-indigo-600">{{ $row->student->user->name }}</a>
                            <div class="text-[11px] font-mono text-slate-400">{{ $row->student->roll_number }}</div>
                        </td>
                        @foreach($subjects as $sub)
                            @php $m = $row->marks->get($sub->id); @endphp
                            <td class="table-td text-center text-xs {{ $m && $m->grade === 'F' ? 'text-rose-600 font-bold' : '' }}">
                                {{ $m ? number_format((float) $m->marks_obtained, 0) : '—' }}
                            </td>
                        @endforeach
                        <td class="table-td text-right font-semibold">{{ $row->obtained }} / {{ $row->max }}</td>
                        <td class="table-td text-right font-bold text-indigo-700">{{ $row->percentage }}%</td>
                        <td class="table-td text-center">
                            <span class="font-bold">{{ $row->grade }}</span>
                            <span class="text-xs text-slate-500">({{ number_format($row->gpa, 2) }})</span>
                        </td>
                        <td class="table-td text-center">
                            @if($row->max > 0)
                                <x-status-badge :status="$row->passed ? 'pass' : 'fail'" />
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="table-td text-right">
                            @if($selectedExam && $row->max > 0)
                                <a href="{{ route('marks.report-card', [$row->student, $selectedExam]) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Report Card</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="12" class="px-4 py-10 text-center text-sm text-slate-400">No results available for this selection.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
