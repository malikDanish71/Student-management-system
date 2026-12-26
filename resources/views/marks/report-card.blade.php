@extends('layouts.app')

@section('title', 'Report Card — ' . $student->user->name)
@section('header', 'Academic Report Card')
@section('subheader', $exam->name . ' • ' . $student->user->name)

@section('header-actions')
    <button type="button" onclick="window.print()" class="btn-primary text-xs">Print / Save PDF</button>
@endsection

@section('content')
<div class="card print-full max-w-3xl mx-auto p-8 sm:p-10">
    <!-- School Header -->
    <div class="flex items-start justify-between border-b-2 border-indigo-600 pb-6 mb-6">
        <div>
            <div class="text-2xl font-bold text-slate-900">Olasync SMS</div>
            <div class="text-sm text-slate-500">Official Student Academic Transcript</div>
        </div>
        <div class="text-right">
            <div class="text-sm font-bold text-indigo-700">{{ $exam->name }}</div>
            <div class="text-xs text-slate-500">Academic Year: {{ $exam->academic_year }}</div>
            <div class="text-xs text-slate-500">Issued: {{ now()->format('M d, Y') }}</div>
        </div>
    </div>

    <!-- Student Details -->
    <div class="grid sm:grid-cols-2 gap-4 rounded-xl bg-slate-50 p-4 mb-6 text-sm">
        <div><span class="text-slate-500">Student Name:</span> <strong class="text-slate-900 ml-1">{{ $student->user->name }}</strong></div>
        <div><span class="text-slate-500">Roll Number:</span> <strong class="font-mono text-slate-900 ml-1">{{ $student->roll_number }}</strong></div>
        <div><span class="text-slate-500">Class &amp; Section:</span> <strong class="text-slate-900 ml-1">{{ $student->schoolClass?->full_name }}</strong></div>
        <div><span class="text-slate-500">Admission No:</span> <strong class="font-mono text-slate-900 ml-1">{{ $student->admission_number }}</strong></div>
        <div><span class="text-slate-500">Guardian:</span> <strong class="text-slate-900 ml-1">{{ $student->guardian_name ?: '—' }}</strong></div>
        <div><span class="text-slate-500">Attendance:</span> <strong class="text-slate-900 ml-1">{{ $attendancePct }}%</strong></div>
    </div>

    <!-- Marks Table -->
    <table class="w-full border border-slate-200 rounded-lg overflow-hidden mb-6 text-sm">
        <thead class="bg-slate-900 text-white">
            <tr>
                <th class="px-4 py-3 text-left font-semibold">Subject</th>
                <th class="px-4 py-3 text-center font-semibold">Code</th>
                <th class="px-4 py-3 text-right font-semibold">Max Marks</th>
                <th class="px-4 py-3 text-right font-semibold">Obtained</th>
                <th class="px-4 py-3 text-center font-semibold">Grade</th>
                <th class="px-4 py-3 text-left font-semibold">Remarks</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($marks as $m)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $m->subject?->name }}</td>
                    <td class="px-4 py-3 text-center font-mono text-xs text-slate-500">{{ $m->subject?->code }}</td>
                    <td class="px-4 py-3 text-right">{{ number_format((float) $m->max_marks, 0) }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ number_format((float) $m->marks_obtained, 1) }}</td>
                    <td class="px-4 py-3 text-center font-bold {{ $m->grade === 'F' ? 'text-rose-600' : 'text-indigo-700' }}">{{ $m->grade }}</td>
                    <td class="px-4 py-3 text-slate-500 text-xs">{{ $m->remarks ?: '—' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="bg-slate-50 font-bold">
            <tr>
                <td colspan="2" class="px-4 py-3">Grand Total</td>
                <td class="px-4 py-3 text-right">{{ number_format($totalMax, 0) }}</td>
                <td class="px-4 py-3 text-right text-indigo-700">{{ number_format($totalObtained, 1) }}</td>
                <td class="px-4 py-3 text-center text-indigo-700">{{ $overallGrade }}</td>
                <td class="px-4 py-3">{{ $percentage }}%</td>
            </tr>
        </tfoot>
    </table>

    <!-- Summary Badges -->
    <div class="grid grid-cols-3 gap-4 mb-10 text-center">
        <div class="rounded-xl border border-slate-200 p-3">
            <div class="text-xs font-semibold uppercase text-slate-500">Percentage</div>
            <div class="text-xl font-bold text-indigo-700 mt-0.5">{{ $percentage }}%</div>
        </div>
        <div class="rounded-xl border border-slate-200 p-3">
            <div class="text-xs font-semibold uppercase text-slate-500">GPA (4.0)</div>
            <div class="text-xl font-bold text-slate-900 mt-0.5">{{ number_format($gpa, 2) }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 p-3">
            <div class="text-xs font-semibold uppercase text-slate-500">Final Status</div>
            <div class="text-xl font-bold mt-0.5 {{ $passed ? 'text-emerald-600' : 'text-rose-600' }}">{{ $passed ? 'PASS' : 'FAIL' }}</div>
        </div>
    </div>

    <!-- Signatures -->
    <div class="grid grid-cols-3 gap-8 pt-8 text-center text-xs text-slate-500">
        <div class="border-t border-slate-300 pt-2">Class Teacher</div>
        <div class="border-t border-slate-300 pt-2">Controller of Exams</div>
        <div class="border-t border-slate-300 pt-2">Principal</div>
    </div>
</div>
@endsection
