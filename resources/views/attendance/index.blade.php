@extends('layouts.app')

@section('title', 'Mark Attendance')
@section('header', 'Daily Attendance Sheet')
@section('subheader', 'Select a class and date to mark or update attendance in bulk')

@section('header-actions')
    <a href="{{ route('attendance.report') }}" class="btn-secondary text-xs">Monthly Report</a>
@endsection

@section('content')
<div class="card p-4 mb-6">
    <form method="GET" action="{{ route('attendance.index') }}" class="grid sm:grid-cols-3 gap-3 items-end">
        <div>
            <label class="form-label">Class &amp; Section</label>
            <select name="school_class_id" class="form-input" onchange="this.form.submit()">
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" @selected($selectedClassId == $cls->id)>{{ $cls->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Date</label>
            <input type="date" name="date" value="{{ $selectedDate }}" class="form-input" onchange="this.form.submit()">
        </div>
        <button type="submit" class="btn-secondary">Load Sheet</button>
    </form>
</div>

@if($selectedClass && $students->isNotEmpty())
    <form method="POST" action="{{ route('attendance.store') }}" class="card overflow-hidden">
        @csrf
        <input type="hidden" name="school_class_id" value="{{ $selectedClass->id }}">
        <input type="hidden" name="attendance_date" value="{{ $selectedDate }}">

        <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 bg-slate-50/70">
            <div>
                <h2 class="text-base font-bold text-slate-900">{{ $selectedClass->full_name }} — {{ \Carbon\Carbon::parse($selectedDate)->format('D, M d, Y') }}</h2>
                <p class="text-xs text-slate-500">
                    @if($existing->isNotEmpty())
                        Updating existing attendance ({{ $existing->count() }} records loaded)
                    @else
                        No attendance saved for this date yet — defaults to Present
                    @endif
                </p>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="markAll('present')" class="rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1.5 text-xs font-semibold">Mark All Present</button>
                <button type="button" onclick="markAll('absent')" class="rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 px-3 py-1.5 text-xs font-semibold">Mark All Absent</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="table-th">Roll No</th>
                        <th class="table-th">Student</th>
                        <th class="table-th">Status</th>
                        <th class="table-th">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($students as $student)
                        @php
                            $currentStatus = $existing->get($student->id)?->status ?? 'present';
                            $currentRemarks = $existing->get($student->id)?->remarks ?? '';
                        @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="table-td font-mono text-xs font-bold">{{ $student->roll_number }}</td>
                            <td class="table-td font-medium text-slate-900">{{ $student->user->name }}</td>
                            <td class="table-td">
                                <div class="flex flex-wrap gap-2">
                                    @php
                                        $pillStyles = [
                                            'present' => 'peer-checked:bg-emerald-600 peer-checked:border-emerald-600',
                                            'absent' => 'peer-checked:bg-rose-600 peer-checked:border-rose-600',
                                            'late' => 'peer-checked:bg-amber-500 peer-checked:border-amber-500',
                                            'excused' => 'peer-checked:bg-sky-600 peer-checked:border-sky-600',
                                        ];
                                    @endphp
                                    @foreach($pillStyles as $val => $checkedClasses)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendance[{{ $student->id }}][status]" value="{{ $val }}" @checked($currentStatus === $val) class="peer sr-only att-radio" data-status="{{ $val }}">
                                            <span class="inline-block rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold capitalize text-slate-600 transition {{ $checkedClasses }} peer-checked:text-white">
                                                {{ $val }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </td>
                            <td class="table-td">
                                <input type="text" name="attendance[{{ $student->id }}][remarks]" value="{{ $currentRemarks }}" placeholder="Optional note..." class="form-input py-1.5 text-xs">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 flex justify-end bg-slate-50/50">
            <button type="submit" class="btn-primary">Save Attendance</button>
        </div>
    </form>
@else
    <div class="card p-10 text-center text-sm text-slate-400">No active students found for this class.</div>
@endif
@endsection

@push('scripts')
<script>
    function markAll(status) {
        document.querySelectorAll(`.att-radio[data-status="${status}"]`).forEach(el => {
            el.checked = true;
        });
    }
</script>
@endpush
