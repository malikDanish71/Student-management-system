@extends('layouts.app')

@section('title', 'Teacher Dashboard')
@section('header', 'Teacher Dashboard')
@section('subheader', 'Welcome back, ' . auth()->user()->name . ' — manage classes, attendance, and grading')

@section('header-actions')
    <a href="{{ route('attendance.index') }}" class="btn-primary">Mark Attendance</a>
    <a href="{{ route('marks.index') }}" class="btn-secondary">Enter Marks</a>
@endsection

@section('content')
<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Assigned Classes</p>
        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $myClasses->count() }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $mySubjects->count() }} subject(s)</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Students</p>
        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $studentCount }}</p>
        <p class="mt-1 text-xs text-slate-500">Across your classes</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Latest Attendance</p>
        <p class="mt-2 text-3xl font-bold text-emerald-600">
            {{ $latestTotal > 0 ? round(($latestPresent / $latestTotal) * 100, 1) : 0 }}%
        </p>
        <p class="mt-1 text-xs text-slate-500">{{ $latestPresent }} / {{ $latestTotal }} present</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Marks Entries</p>
        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $marksCount }}</p>
        <p class="mt-1 text-xs text-slate-500">Grades recorded by you</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- My Classes -->
        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">My Classes &amp; Quick Actions</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                @forelse($myClasses->unique('id') as $cls)
                    <div class="rounded-xl border border-slate-200 p-4 hover:border-indigo-300 transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="font-bold text-slate-900">{{ $cls->full_name }}</div>
                            <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">{{ $cls->students_count }} students</span>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-3">
                            <a href="{{ route('attendance.index', ['school_class_id' => $cls->id]) }}" class="rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1.5 text-xs font-semibold">Attendance</a>
                            <a href="{{ route('marks.index', ['school_class_id' => $cls->id]) }}" class="rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1.5 text-xs font-semibold">Marks</a>
                            <a href="{{ route('marks.results', ['school_class_id' => $cls->id]) }}" class="rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 px-3 py-1.5 text-xs font-semibold">Results</a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No classes assigned yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                <h2 class="text-base font-bold text-slate-900">Recent Attendance Logs</h2>
                <a href="{{ route('attendance.report') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Monthly report</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="table-th">Student</th>
                            <th class="table-th">Class</th>
                            <th class="table-th">Date</th>
                            <th class="table-th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentAttendance as $row)
                            <tr>
                                <td class="table-td font-medium text-slate-900">{{ $row->student?->user?->name }}</td>
                                <td class="table-td">{{ $row->schoolClass?->full_name }}</td>
                                <td class="table-td text-slate-500">{{ $row->attendance_date->format('M d, Y') }}</td>
                                <td class="table-td"><x-status-badge :status="$row->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400">No logs yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">My Subjects</h2>
            <div class="space-y-2.5">
                @forelse($mySubjects as $sub)
                    <div class="rounded-xl bg-slate-50 border border-slate-100 px-3.5 py-2.5 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ $sub->name }}</div>
                            <div class="text-xs text-slate-500">{{ $sub->schoolClass?->full_name }} &bull; {{ $sub->code }}</div>
                        </div>
                        <span class="text-xs font-semibold text-slate-500">{{ $sub->max_marks }} pts</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No subjects assigned.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Announcements</h2>
            <div class="space-y-3">
                @forelse($announcements as $note)
                    <div class="border-l-4 border-emerald-500 pl-3.5">
                        <div class="text-sm font-semibold text-slate-900">{{ $note->title }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $note->body }}</div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No announcements.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
