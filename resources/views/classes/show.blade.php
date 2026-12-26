@extends('layouts.app')

@section('title', $schoolClass->full_name)
@section('header', $schoolClass->full_name)
@section('subheader', 'Academic Year ' . $schoolClass->academic_year . ' • Class Teacher: ' . ($schoolClass->teacher?->name ?? 'Unassigned'))

@section('header-actions')
    <a href="{{ route('attendance.index', ['school_class_id' => $schoolClass->id]) }}" class="btn-primary text-xs">Mark Attendance</a>
    <a href="{{ route('classes.index') }}" class="btn-secondary text-xs">All Classes</a>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-base font-bold text-slate-900">Enrolled Students ({{ $schoolClass->students->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="table-th">Roll No</th>
                        <th class="table-th">Student</th>
                        <th class="table-th">Email</th>
                        <th class="table-th">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($schoolClass->students as $s)
                        <tr>
                            <td class="table-td font-mono text-xs font-bold">{{ $s->roll_number }}</td>
                            <td class="table-td"><a href="{{ route('students.show', $s) }}" class="font-semibold text-indigo-600 hover:underline">{{ $s->user->name }}</a></td>
                            <td class="table-td text-slate-500">{{ $s->user->email }}</td>
                            <td class="table-td"><x-status-badge :status="$s->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400">No students enrolled yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-6 h-fit">
        <h2 class="text-base font-bold text-slate-900 mb-4">Subjects ({{ $schoolClass->subjects->count() }})</h2>
        <div class="space-y-3">
            @forelse($schoolClass->subjects as $sub)
                <div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-sm text-slate-900">{{ $sub->name }}</span>
                        <span class="font-mono text-xs text-slate-500">{{ $sub->code }}</span>
                    </div>
                    <div class="text-xs text-slate-500 mt-1">Teacher: {{ $sub->teacher?->name ?? 'Unassigned' }} &bull; Max: {{ $sub->max_marks }}</div>
                </div>
            @empty
                <p class="text-sm text-slate-400">No subjects added.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
