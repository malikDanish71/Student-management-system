@extends('layouts.app')

@section('title', 'Fee Management')
@section('header', 'Fee Management')
@section('subheader', 'Generate invoices, record partial/full payments, and print receipts')

@section('header-actions')
    <a href="{{ route('fees.export', request()->query()) }}" class="btn-secondary text-xs">Export CSV</a>
    <a href="{{ route('fees.structures') }}" class="btn-secondary text-xs">Fee Structures</a>
@endsection

@section('content')
<!-- KPI Summary -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card p-4"><p class="text-xs font-semibold uppercase text-slate-500">Total Billed</p><p class="mt-1 text-2xl font-bold text-slate-900">${{ number_format($totalBilled, 2) }}</p></div>
    <div class="card p-4"><p class="text-xs font-semibold uppercase text-slate-500">Collected</p><p class="mt-1 text-2xl font-bold text-emerald-600">${{ number_format($totalCollected, 2) }}</p></div>
    <div class="card p-4"><p class="text-xs font-semibold uppercase text-slate-500">Pending Balance</p><p class="mt-1 text-2xl font-bold text-amber-600">${{ number_format($totalPending, 2) }}</p></div>
    <div class="card p-4"><p class="text-xs font-semibold uppercase text-slate-500">Overdue Invoices</p><p class="mt-1 text-2xl font-bold text-rose-600">{{ $overdueCount }}</p></div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Invoices Table -->
    <div class="lg:col-span-2 card overflow-hidden">
        <div class="p-4 border-b border-slate-100">
            <form method="GET" action="{{ route('fees.index') }}" class="grid sm:grid-cols-4 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search invoice, student..." class="form-input sm:col-span-2">
                <select name="status" class="form-input">
                    <option value="">All Status</option>
                    @foreach(['unpaid', 'partial', 'paid', 'overdue'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary">Filter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="table-th">Invoice</th>
                        <th class="table-th">Student</th>
                        <th class="table-th">Title</th>
                        <th class="table-th text-right">Net</th>
                        <th class="table-th text-right">Balance</th>
                        <th class="table-th">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($fees as $fee)
                        <tr class="hover:bg-slate-50/70">
                            <td class="table-td font-mono text-xs">
                                <a href="{{ route('fees.show', $fee) }}" class="text-indigo-600 font-semibold hover:underline">{{ $fee->invoice_number }}</a>
                                <div class="text-[10px] text-slate-400">Due {{ $fee->due_date->format('M d, Y') }}</div>
                            </td>
                            <td class="table-td">
                                <div class="font-medium text-slate-900">{{ $fee->student?->user?->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $fee->student?->schoolClass?->full_name }}</div>
                            </td>
                            <td class="table-td text-xs text-slate-600">{{ $fee->title }}</td>
                            <td class="table-td text-right font-medium">${{ number_format($fee->net_amount, 2) }}</td>
                            <td class="table-td text-right font-semibold {{ $fee->balance > 0 ? 'text-amber-600' : 'text-emerald-600' }}">${{ number_format($fee->balance, 2) }}</td>
                            <td class="table-td"><x-status-badge :status="$fee->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-400">No invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($fees->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">{{ $fees->links() }}</div>
        @endif
    </div>

    <!-- Generate Invoice Form -->
    <div class="card p-6 h-fit">
        <h2 class="text-base font-bold text-slate-900 mb-4">Generate Fee Invoice</h2>
        <form method="POST" action="{{ route('fees.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">Assign To *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold cursor-pointer">
                        <input type="radio" name="target" value="class" checked onchange="toggleFeeTarget(this.value)"> Whole Class
                    </label>
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold cursor-pointer">
                        <input type="radio" name="target" value="student" onchange="toggleFeeTarget(this.value)"> Single Student
                    </label>
                </div>
            </div>

            <div id="target-class">
                <label class="form-label">Class *</label>
                <select name="school_class_id" class="form-input">
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}">{{ $cls->full_name }}</option>
                    @endforeach
                </select>
            </div>

            <div id="target-student" class="hidden">
                <label class="form-label">Student *</label>
                <select name="student_id" class="form-input">
                    @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->user->name }} ({{ $s->roll_number }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Template (Optional)</label>
                <select name="fee_structure_id" class="form-input" onchange="applyStructure(this)">
                    <option value="">Custom Fee</option>
                    @foreach($structures as $st)
                        <option value="{{ $st->id }}" data-title="{{ $st->title }}" data-amount="{{ $st->amount }}">{{ $st->title }} (${{ number_format($st->amount, 2) }})</option>
                    @endforeach
                </select>
            </div>

            <div><label class="form-label">Invoice Title *</label><input type="text" id="fee-title" name="title" placeholder="Tuition Fee - January 2027" required class="form-input"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Amount ($) *</label><input type="number" step="0.01" id="fee-amount" name="amount" required class="form-input"></div>
                <div><label class="form-label">Discount ($)</label><input type="number" step="0.01" name="discount" value="0" class="form-input"></div>
            </div>
            <div><label class="form-label">Due Date *</label><input type="date" name="due_date" value="{{ now()->addDays(14)->toDateString() }}" required class="form-input"></div>
            <div><label class="form-label">Remarks</label><textarea name="remarks" rows="2" class="form-input"></textarea></div>

            <button type="submit" class="btn-primary w-full">Generate Invoice(s)</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleFeeTarget(val) {
        document.getElementById('target-class').classList.toggle('hidden', val !== 'class');
        document.getElementById('target-student').classList.toggle('hidden', val !== 'student');
    }
    function applyStructure(sel) {
        const opt = sel.options[sel.selectedIndex];
        if (opt.dataset.title) document.getElementById('fee-title').value = opt.dataset.title;
        if (opt.dataset.amount) document.getElementById('fee-amount').value = opt.dataset.amount;
    }
</script>
@endpush
