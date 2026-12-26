@extends('layouts.app')

@section('title', 'Attendance Report')
@section('header', 'Monthly Attendance Matrix')
@section('subheader', 'Review attendance percentages and export CSV reports')

@section('header-actions')
    <a href="{{ route('attendance.export', ['school_class_id' => $selectedClassId, 'month' => $selectedMonth]) }}" class="btn-secondary text-xs">Export CSV</a>
    <a href="{{ route('attendance.index') }}" class="btn-primary text-xs">Mark Attendance</a>
@endsection

@section('content')
<div class="card p-4 mb-6">
    <form method="GET" action="{{ route('attendance.report') }}" class="grid sm:grid-cols-3 gap-3 items-end">
        <div>
            <label class="form-label">Class</label>
            <select name="school_class_id" class="form-input" onchange="this.form.submit()">
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" @selected($selectedClassId == $cls->id)>{{ $cls->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Month</label>
            <input type="month" name="month" value="{{ $selectedMonth }}" class="form-input" onchange="this.form.submit()">
        </div>
        <button type="submit" class="btn-secondary">Generate Report</button>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center gap-4 text-xs font-semibold">
        <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-emerald-500"></span> P = Present</span>
        <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-amber-400"></span> L = Late</span>
        <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-rose-500"></span> A = Absent</span>
        <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-sky-400"></span> E = Excused</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full divide-y divide-slate-100 text-xs">
            <thead class="bg-slate-50">
                <tr>
                    <th class="table-th sticky left-0 bg-slate-50 z-10">Student</th>
                    @foreach($dates as $d)
                        <th class="px-2 py-3 text-center font-semibold text-slate-500">{{ \Carbon\Carbon::parse($d)->format('d') }}</th>
                    @endforeach
                    <th class="table-th text-right">Rate</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($students as $student)
                    @php
                        $present = 0;
                        $total = count($dates);
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-2.5 font-medium text-slate-900 whitespace-nowrap sticky left-0 bg-white">
                            <a href="{{ route('students.show', $student) }}" class="hover:text-indigo-600">{{ $student->user->name }}</a>
                            <span class="text-slate-400 font-mono ml-1">({{ $student->roll_number }})</span>
                        </td>
                        @foreach($dates as $d)
                            @php
                                $st = $matrix[$student->id][$d] ?? null;
                                if (in_array($st, ['present', 'late'])) $present++;
                                $cell = match ($st) {
                                    'present' => ['P', 'bg-emerald-50 text-emerald-700'],
                                    'late' => ['L', 'bg-amber-50 text-amber-700'],
                                    'absent' => ['A', 'bg-rose-50 text-rose-700'],
                                    'excused' => ['E', 'bg-sky-50 text-sky-700'],
                                    default => ['—', 'text-slate-300'],
                                };
                            @endphp
                            <td class="px-1.5 py-2 text-center">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded font-bold {{ $cell[1] }}">{{ $cell[0] }}</span>
                            </td>
                        @endforeach
                        @php $rate = $total > 0 ? round(($present / $total) * 100, 1) : 0; @endphp
                        <td class="px-4 py-2.5 text-right font-bold {{ $rate >= 75 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $rate }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="20" class="px-4 py-10 text-center text-sm text-slate-400">No attendance logs found for this month.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
