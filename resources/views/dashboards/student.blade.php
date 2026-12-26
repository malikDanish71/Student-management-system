@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('header', 'Student Portal')
@section('subheader', $student ? $student->schoolClass?->full_name . ' • Roll No: ' . $student->roll_number : 'Your personal academic overview')

@section('content')
@if(! $student)
    <div class="card p-10 text-center">
        <h2 class="text-lg font-bold text-slate-900">Student Profile Not Linked</h2>
        <p class="mt-2 text-sm text-slate-500">Please contact the school administrator to link your account to a student record.</p>
    </div>
@else
<!-- KPI Grid -->
<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Attendance</p>
        <p class="mt-2 text-3xl font-bold {{ $attendanceRate >= 75 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $attendanceRate }}%</p>
        <p class="mt-1 text-xs text-slate-500">{{ $attendanceSummary->get('present', 0) }} present of {{ $totalDays }} days</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Average Score</p>
        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $avgScore }}%</p>
        <p class="mt-1 text-xs text-slate-500">Across all graded exams</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Cumulative GPA</p>
        <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($gpa, 2) }}</p>
        <p class="mt-1 text-xs text-slate-500">Out of 4.00 scale</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pending Fees</p>
        <p class="mt-2 text-3xl font-bold {{ $pendingFee > 0 ? 'text-amber-600' : 'text-emerald-600' }}">${{ number_format($pendingFee, 2) }}</p>
        <p class="mt-1 text-xs text-slate-500">Total paid: ${{ number_format($paidFee, 2) }}</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Recent Marks -->
        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Recent Marks &amp; Grades</h2>
                <a href="{{ route('marks.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">All results &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="table-th">Subject</th>
                            <th class="table-th">Exam</th>
                            <th class="table-th">Score</th>
                            <th class="table-th">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentMarks as $mark)
                            <tr>
                                <td class="table-td font-medium text-slate-900">{{ $mark->subject?->name }}</td>
                                <td class="table-td text-slate-500">{{ $mark->exam?->name }}</td>
                                <td class="table-td font-semibold">{{ $mark->marks_obtained }} / {{ $mark->max_marks }}</td>
                                <td class="table-td">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $mark->grade === 'F' ? 'bg-rose-50 text-rose-700' : 'bg-indigo-50 text-indigo-700' }}">
                                        {{ $mark->grade }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400">No exam marks published yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Published Report Cards -->
        @if($publishedExams->isNotEmpty())
            <div class="card p-6">
                <h2 class="text-base font-bold text-slate-900 mb-4">Printable Report Cards</h2>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach($publishedExams as $exam)
                        <a href="{{ route('marks.report-card', [$student, $exam]) }}" class="flex items-center justify-between rounded-xl border border-slate-200 p-4 hover:border-indigo-400 hover:bg-indigo-50/30 transition">
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ $exam->name }}</div>
                                <div class="text-xs text-slate-500">{{ $exam->academic_year }}</div>
                            </div>
                            <span class="text-xs font-semibold text-indigo-600">View &rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="space-y-6">
        <!-- Recent Attendance -->
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Recent Attendance</h2>
                <a href="{{ route('attendance.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">History</a>
            </div>
            <div class="space-y-2.5">
                @forelse($recentAttendance as $att)
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100 last:border-0">
                        <span class="text-sm text-slate-700">{{ $att->attendance_date->format('D, M d') }}</span>
                        <x-status-badge :status="$att->status" />
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No attendance logged yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Announcements -->
        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Notices</h2>
            <div class="space-y-3">
                @forelse($announcements as $note)
                    <div class="border-l-4 border-sky-500 pl-3.5">
                        <div class="text-sm font-semibold text-slate-900">{{ $note->title }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $note->body }}</div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No notices available.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif
@endsection
