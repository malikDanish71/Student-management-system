@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('header', 'Admin Dashboard')
@section('subheader', 'Overview of students, attendance, exams, and fee collections')

@section('header-actions')
    <a href="{{ route('students.create') }}" class="btn-primary">+ Register Student</a>
@endsection

@section('content')
<!-- KPI Grid -->
<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Students</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($totalStudents) }}</p>
                <p class="mt-1 text-xs text-emerald-600 font-medium">{{ $activeStudents }} active enrolled</p>
            </div>
            <div class="h-12 w-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z"/></svg>
            </div>
        </div>
    </div>

    <div class="card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Faculty &amp; Classes</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalTeachers }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $totalClasses }} classes &bull; {{ $totalSubjects }} subjects</p>
            </div>
            <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
            </div>
        </div>
    </div>

    <div class="card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Attendance Rate</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $attendanceRate }}%</p>
                <p class="mt-1 text-xs text-slate-500">Latest log: {{ \Carbon\Carbon::parse($latestAttendanceDate)->format('M d') }}</p>
            </div>
            <div class="h-12 w-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
        </div>
    </div>

    <div class="card p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Fee Collected</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">${{ number_format($totalCollected, 0) }}</p>
                <p class="mt-1 text-xs {{ $totalPending > 0 ? 'text-amber-600' : 'text-emerald-600' }} font-medium">
                    ${{ number_format($totalPending, 0) }} pending @if($overdueCount > 0) ({{ $overdueCount }} overdue) @endif
                </p>
            </div>
            <div class="h-12 w-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid lg:grid-cols-3 gap-6 mb-6">
    <!-- Attendance Trend Bar Chart (Pure CSS, Zero CDN) -->
    <div class="lg:col-span-2 card p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-base font-bold text-slate-900">7-Day Attendance Trend</h2>
                <p class="text-xs text-slate-500">Present + late students percentage per recorded school day</p>
            </div>
            <a href="{{ route('attendance.report') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Full report &rarr;</a>
        </div>
        <div class="flex items-end justify-between gap-3 h-48 pt-4">
            @forelse($attendanceTrend as $day)
                @php
                    $pct = $day->total_count > 0 ? round(($day->present_count / $day->total_count) * 100) : 0;
                @endphp
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <span class="text-xs font-semibold text-slate-600">{{ $pct }}%</span>
                    <div class="w-full max-w-[52px] rounded-t-xl bg-slate-100 h-32 flex items-end overflow-hidden">
                        <div class="w-full rounded-t-xl bg-gradient-to-t from-indigo-600 to-sky-400 transition-all" style="height: {{ $pct }}%"></div>
                    </div>
                    <span class="text-[11px] font-medium text-slate-500">{{ \Carbon\Carbon::parse($day->attendance_date)->format('M d') }}</span>
                </div>
            @empty
                <div class="w-full text-center text-sm text-slate-400 py-12">No attendance data recorded yet.</div>
            @endforelse
        </div>
    </div>

    <!-- Fee Progress & Class Breakdown -->
    <div class="card p-6 flex flex-col justify-between">
        <div>
            <h2 class="text-base font-bold text-slate-900">Collection Progress</h2>
            <p class="text-xs text-slate-500 mb-4">Total billed: ${{ number_format($totalBilled, 2) }}</p>
            @php
                $collectPct = $totalBilled > 0 ? min(100, round(($totalCollected / $totalBilled) * 100, 1)) : 0;
            @endphp
            <div class="flex items-end justify-between mb-2">
                <span class="text-2xl font-bold text-emerald-600">{{ $collectPct }}%</span>
                <span class="text-xs text-slate-500">${{ number_format($totalCollected, 0) }} / ${{ number_format($totalBilled, 0) }}</span>
            </div>
            <div class="h-3 rounded-full bg-slate-100 overflow-hidden mb-6">
                <div class="h-full rounded-full bg-emerald-500" style="width: {{ $collectPct }}%"></div>
            </div>

            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Students by Class</h3>
            <div class="space-y-3">
                @foreach($classDistribution as $cls)
                    <div>
                        <div class="flex justify-between text-xs font-medium mb-1">
                            <a href="{{ route('classes.show', $cls) }}" class="text-slate-700 hover:text-indigo-600">{{ $cls->full_name }}</a>
                            <span class="text-slate-500">{{ $cls->students_count }} / {{ $cls->capacity }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-indigo-500" style="width: {{ min(100, round(($cls->students_count / max(1, $cls->capacity)) * 100)) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <a href="{{ route('fees.index') }}" class="mt-5 btn-secondary w-full text-xs">Manage Fees &amp; Invoices</a>
    </div>
</div>

<!-- Tables Row -->
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Recent Payments -->
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Recent Fee Payments</h2>
            <a href="{{ route('fees.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">View all</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="table-th">Receipt</th>
                        <th class="table-th">Student</th>
                        <th class="table-th">Amount</th>
                        <th class="table-th">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentPayments as $pay)
                        <tr class="hover:bg-slate-50/70">
                            <td class="table-td font-mono text-xs">
                                <a href="{{ route('fees.receipt', $pay) }}" class="text-indigo-600 hover:underline">{{ $pay->receipt_number }}</a>
                            </td>
                            <td class="table-td font-medium text-slate-900">{{ $pay->fee?->student?->user?->name }}</td>
                            <td class="table-td font-semibold text-emerald-600">${{ number_format($pay->amount, 2) }}</td>
                            <td class="table-td text-slate-500">{{ $pay->payment_date->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Announcements & Upcoming Exams -->
    <div class="space-y-6">
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Exams Schedule</h2>
                <a href="{{ route('exams.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Manage</a>
            </div>
            <div class="space-y-3">
                @forelse($upcomingExams as $exam)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ $exam->name }}</div>
                            <div class="text-xs text-slate-500">{{ $exam->start_date?->format('M d, Y') ?? 'TBA' }} &bull; {{ $exam->academic_year }}</div>
                        </div>
                        <x-status-badge :status="$exam->status" />
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No exams scheduled.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Latest Announcements</h2>
                <a href="{{ route('announcements.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">View all</a>
            </div>
            <div class="space-y-3">
                @forelse($announcements as $note)
                    <div class="border-l-4 border-indigo-500 pl-3.5 py-0.5">
                        <div class="text-sm font-semibold text-slate-900">{{ $note->title }}</div>
                        <div class="text-xs text-slate-500 line-clamp-2 mt-0.5">{{ $note->body }}</div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No announcements posted.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
