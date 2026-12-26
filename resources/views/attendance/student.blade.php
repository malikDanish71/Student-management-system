@extends('layouts.app')

@section('title', 'My Attendance')
@section('header', 'My Attendance History')
@section('subheader', $student ? $student->schoolClass?->full_name . ' • Roll No: ' . $student->roll_number : '')

@section('content')
@php
    $total = $summary->sum();
    $pct = $total > 0 ? round((($summary->get('present', 0) + $summary->get('late', 0)) / $total) * 100, 1) : 0;
@endphp
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="card p-4 text-center"><div class="text-2xl font-bold text-indigo-600">{{ $pct }}%</div><div class="text-xs font-semibold text-slate-500">Overall Rate</div></div>
    <div class="card p-4 text-center"><div class="text-2xl font-bold text-emerald-600">{{ $summary->get('present', 0) }}</div><div class="text-xs font-semibold text-slate-500">Present</div></div>
    <div class="card p-4 text-center"><div class="text-2xl font-bold text-amber-600">{{ $summary->get('late', 0) }}</div><div class="text-xs font-semibold text-slate-500">Late</div></div>
    <div class="card p-4 text-center"><div class="text-2xl font-bold text-rose-600">{{ $summary->get('absent', 0) }}</div><div class="text-xs font-semibold text-slate-500">Absent</div></div>
    <div class="card p-4 text-center"><div class="text-2xl font-bold text-sky-600">{{ $summary->get('excused', 0) }}</div><div class="text-xs font-semibold text-slate-500">Excused</div></div>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="table-th">Date</th>
                    <th class="table-th">Day</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Marked By</th>
                    <th class="table-th">Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($attendances as $att)
                    <tr>
                        <td class="table-td font-medium text-slate-900">{{ $att->attendance_date->format('M d, Y') }}</td>
                        <td class="table-td text-slate-500">{{ $att->attendance_date->format('l') }}</td>
                        <td class="table-td"><x-status-badge :status="$att->status" /></td>
                        <td class="table-td text-slate-500">{{ $att->marker?->name ?? 'System' }}</td>
                        <td class="table-td text-slate-500">{{ $att->remarks ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-400">No attendance records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($attendances, 'hasPages') && $attendances->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $attendances->links() }}</div>
    @endif
</div>
@endsection
