@extends('layouts.app')

@section('title', $student->user->name)
@section('header', 'Student Profile')
@section('subheader', $student->admission_number . ' • ' . $student->schoolClass?->full_name)

@section('header-actions')
    @if(auth()->user()->isAdmin())
        <a href="{{ route('students.edit', $student) }}" class="btn-primary text-xs">Edit Profile</a>
    @endif
@endsection

@section('content')
<!-- Header Card -->
<div class="card p-6 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center gap-5">
        @if($student->user->avatar_url)
            <img src="{{ $student->user->avatar_url }}" alt="{{ $student->user->name }}" class="h-20 w-20 rounded-2xl object-cover ring-4 ring-indigo-50">
        @else
            <div class="h-20 w-20 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-2xl font-bold shadow-lg shadow-indigo-200">{{ $student->user->initials }}</div>
        @endif
        <div class="flex-1">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-2xl font-bold text-slate-900">{{ $student->user->name }}</h2>
                <x-status-badge :status="$student->status" />
            </div>
            <p class="text-sm text-slate-500 mt-1">{{ $student->user->email }} @if($student->user->phone) &bull; {{ $student->user->phone }} @endif</p>
            <div class="mt-3 flex flex-wrap gap-3 text-xs font-semibold text-slate-600">
                <span class="rounded-lg bg-slate-100 px-3 py-1">Roll: {{ $student->roll_number }}</span>
                <span class="rounded-lg bg-slate-100 px-3 py-1">Class: {{ $student->schoolClass?->full_name }}</span>
                <span class="rounded-lg bg-slate-100 px-3 py-1">Attendance: {{ $attendancePct }}%</span>
                <span class="rounded-lg {{ $totalBalance > 0 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }} px-3 py-1">
                    Fee Balance: ${{ number_format($totalBalance, 2) }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Info Grid -->
<div class="grid lg:grid-cols-3 gap-6 mb-6">
    <div class="card p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Personal &amp; Guardian Details</h3>
        <dl class="space-y-2.5 text-sm">
            <div class="flex justify-between"><dt class="text-slate-500">Gender</dt><dd class="font-medium capitalize">{{ $student->gender }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Date of Birth</dt><dd class="font-medium">{{ $student->date_of_birth?->format('M d, Y') ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Blood Group</dt><dd class="font-medium">{{ $student->blood_group ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Admission Date</dt><dd class="font-medium">{{ $student->admission_date?->format('M d, Y') ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Class Teacher</dt><dd class="font-medium">{{ $student->schoolClass?->teacher?->name ?? '—' }}</dd></div>
            <div class="pt-3 mt-3 border-t border-slate-100">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Guardian</dt>
                <dd class="font-semibold text-slate-900">{{ $student->guardian_name ?? '—' }}</dd>
                <dd class="text-xs text-slate-500">{{ $student->guardian_phone }} {{ $student->guardian_email ? '• ' . $student->guardian_email : '' }}</dd>
            </div>
        </dl>
    </div>

    <div class="lg:col-span-2 card p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Attendance Summary ({{ $totalAtt }} recorded days)</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
            <div class="rounded-xl bg-emerald-50 p-3 text-center">
                <div class="text-2xl font-bold text-emerald-700">{{ $attendanceCounts->get('present', 0) }}</div>
                <div class="text-xs font-semibold text-emerald-600">Present</div>
            </div>
            <div class="rounded-xl bg-amber-50 p-3 text-center">
                <div class="text-2xl font-bold text-amber-700">{{ $attendanceCounts->get('late', 0) }}</div>
                <div class="text-xs font-semibold text-amber-600">Late</div>
            </div>
            <div class="rounded-xl bg-rose-50 p-3 text-center">
                <div class="text-2xl font-bold text-rose-700">{{ $attendanceCounts->get('absent', 0) }}</div>
                <div class="text-xs font-semibold text-rose-600">Absent</div>
            </div>
            <div class="rounded-xl bg-sky-50 p-3 text-center">
                <div class="text-2xl font-bold text-sky-700">{{ $attendanceCounts->get('excused', 0) }}</div>
                <div class="text-xs font-semibold text-sky-600">Excused</div>
            </div>
        </div>
        <div class="flex flex-wrap gap-1.5">
            @foreach($student->attendances->take(20) as $att)
                @php
                    $dot = match ($att->status) {
                        'present' => 'bg-emerald-500 text-white',
                        'late' => 'bg-amber-400 text-white',
                        'absent' => 'bg-rose-500 text-white',
                        default => 'bg-sky-400 text-white',
                    };
                @endphp
                <div title="{{ $att->attendance_date->format('M d, Y') }}: {{ ucfirst($att->status) }}" class="h-8 w-8 rounded-lg {{ $dot }} flex items-center justify-center text-[10px] font-bold">
                    {{ $att->attendance_date->format('d') }}
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Exam Results -->
<div class="card p-6 mb-6">
    <h3 class="text-base font-bold text-slate-900 mb-4">Academic Results</h3>
    @forelse($exams as $exam)
        @php
            $examMarks = $marksByExam->get($exam->id);
            $obt = $examMarks->sum('marks_obtained');
            $max = $examMarks->sum('max_marks');
            $pct = $max > 0 ? round(($obt / $max) * 100, 1) : 0;
        @endphp
        <div class="mb-6 last:mb-0 border border-slate-200 rounded-xl overflow-hidden">
            <div class="bg-slate-50 px-4 py-3 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="font-bold text-slate-900">{{ $exam->name }}</span>
                    <span class="text-xs text-slate-500 ml-2">{{ $obt }} / {{ $max }} ({{ $pct }}%)</span>
                </div>
                <a href="{{ route('marks.report-card', [$student, $exam]) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Printable Report Card &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-slate-100">
                    <thead>
                        <tr>
                            <th class="table-th">Subject</th>
                            <th class="table-th">Marks</th>
                            <th class="table-th">Grade</th>
                            <th class="table-th">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($examMarks as $m)
                            <tr>
                                <td class="table-td font-medium">{{ $m->subject?->name }}</td>
                                <td class="table-td">{{ $m->marks_obtained }} / {{ $m->max_marks }}</td>
                                <td class="table-td font-bold {{ $m->grade === 'F' ? 'text-rose-600' : 'text-indigo-700' }}">{{ $m->grade }}</td>
                                <td class="table-td text-slate-500">{{ $m->remarks ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <p class="text-sm text-slate-400">No exam results recorded yet.</p>
    @endforelse
</div>

<!-- Fee History -->
<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
        <h3 class="text-base font-bold text-slate-900">Fee Invoices</h3>
        <span class="text-xs text-slate-500">Paid: <strong class="text-emerald-600">${{ number_format($totalPaid, 2) }}</strong> &bull; Balance: <strong class="text-amber-600">${{ number_format($totalBalance, 2) }}</strong></span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="table-th">Invoice</th>
                    <th class="table-th">Title</th>
                    <th class="table-th">Net</th>
                    <th class="table-th">Paid</th>
                    <th class="table-th">Due Date</th>
                    <th class="table-th">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($student->fees as $fee)
                    <tr>
                        <td class="table-td font-mono text-xs"><a href="{{ route('fees.show', $fee) }}" class="text-indigo-600 hover:underline">{{ $fee->invoice_number }}</a></td>
                        <td class="table-td font-medium">{{ $fee->title }}</td>
                        <td class="table-td">${{ number_format($fee->net_amount, 2) }}</td>
                        <td class="table-td text-emerald-600 font-semibold">${{ number_format($fee->amount_paid, 2) }}</td>
                        <td class="table-td text-slate-500">{{ $fee->due_date->format('M d, Y') }}</td>
                        <td class="table-td"><x-status-badge :status="$fee->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">No invoices generated for this student.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
