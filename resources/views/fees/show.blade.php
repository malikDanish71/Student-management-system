@extends('layouts.app')

@section('title', $fee->invoice_number)
@section('header', 'Invoice ' . $fee->invoice_number)
@section('subheader', $fee->title . ' • ' . $fee->student?->user?->name)

@section('header-actions')
    <a href="{{ route('fees.index') }}" class="btn-secondary text-xs">Back to Fees</a>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="card p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $fee->title }}</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Student: <strong>{{ $fee->student?->user?->name }}</strong> ({{ $fee->student?->roll_number }}) &bull; {{ $fee->student?->schoolClass?->full_name }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1">Due Date: <strong>{{ $fee->due_date->format('M d, Y') }}</strong></p>
                </div>
                <x-status-badge :status="$fee->status" />
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-5">
                <div class="rounded-xl bg-slate-50 p-3.5"><div class="text-xs text-slate-500">Gross Amount</div><div class="text-lg font-bold text-slate-900">${{ number_format($fee->amount, 2) }}</div></div>
                <div class="rounded-xl bg-slate-50 p-3.5"><div class="text-xs text-slate-500">Discount</div><div class="text-lg font-bold text-slate-600">${{ number_format($fee->discount, 2) }}</div></div>
                <div class="rounded-xl bg-emerald-50 p-3.5"><div class="text-xs text-emerald-700">Paid</div><div class="text-lg font-bold text-emerald-700">${{ number_format($fee->amount_paid, 2) }}</div></div>
                <div class="rounded-xl {{ $fee->balance > 0 ? 'bg-amber-50' : 'bg-emerald-50' }} p-3.5"><div class="text-xs {{ $fee->balance > 0 ? 'text-amber-700' : 'text-emerald-700' }}">Balance Due</div><div class="text-lg font-bold {{ $fee->balance > 0 ? 'text-amber-700' : 'text-emerald-700' }}">${{ number_format($fee->balance, 2) }}</div></div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Payment History</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="table-th">Receipt No</th>
                            <th class="table-th">Date</th>
                            <th class="table-th">Method</th>
                            <th class="table-th">Reference</th>
                            <th class="table-th text-right">Amount</th>
                            <th class="table-th text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($fee->payments as $pay)
                            <tr>
                                <td class="table-td font-mono text-xs font-semibold">{{ $pay->receipt_number }}</td>
                                <td class="table-td">{{ $pay->payment_date->format('M d, Y') }}</td>
                                <td class="table-td capitalize">{{ str_replace('_', ' ', $pay->payment_method) }}</td>
                                <td class="table-td text-xs text-slate-500">{{ $pay->reference_no ?: '—' }}</td>
                                <td class="table-td text-right font-semibold text-emerald-600">${{ number_format($pay->amount, 2) }}</td>
                                <td class="table-td text-right"><a href="{{ route('fees.receipt', $pay) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Print Receipt</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">No payments recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Record Payment Panel (Admin only) -->
    @if(auth()->user()->isAdmin())
        <div class="space-y-4">
            @if($fee->balance > 0)
                <div class="card p-6">
                    <h3 class="text-base font-bold text-slate-900 mb-4">Record Payment</h3>
                    <form method="POST" action="{{ route('fees.payments.store', $fee) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="form-label">Amount ($) *</label>
                            <input type="number" step="0.01" min="0.01" max="{{ $fee->balance }}" name="amount" value="{{ $fee->balance }}" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Payment Date *</label>
                            <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Method *</label>
                            <select name="payment_method" required class="form-input">
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="card">Card</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Reference No</label>
                            <input type="text" name="reference_no" placeholder="Optional TXN ID" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="2" class="form-input"></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full">Record Payment</button>
                    </form>
                </div>
            @else
                <div class="card p-6 text-center bg-emerald-50 border-emerald-200">
                    <div class="text-emerald-700 font-bold">Invoice Paid in Full</div>
                    <p class="text-xs text-emerald-600 mt-1">All dues for this invoice have been cleared.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('fees.destroy', $fee) }}" onsubmit="return confirm('Delete this invoice and all its payments?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger w-full">Delete Invoice</button>
            </form>
        </div>
    @endif
</div>
@endsection
