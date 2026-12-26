@extends('layouts.app')

@section('title', 'My Fees & Receipts')
@section('header', 'My Fees & Receipts')
@section('subheader', 'View invoices, payment status, and printable receipts')

@section('content')
<div class="grid sm:grid-cols-3 gap-4 mb-6">
    <div class="card p-5"><p class="text-xs font-semibold uppercase text-slate-500">Total Billed</p><p class="mt-1 text-2xl font-bold text-slate-900">${{ number_format($totalBilled, 2) }}</p></div>
    <div class="card p-5"><p class="text-xs font-semibold uppercase text-slate-500">Total Paid</p><p class="mt-1 text-2xl font-bold text-emerald-600">${{ number_format($totalPaid, 2) }}</p></div>
    <div class="card p-5"><p class="text-xs font-semibold uppercase text-slate-500">Balance Due</p><p class="mt-1 text-2xl font-bold {{ $totalBalance > 0 ? 'text-amber-600' : 'text-emerald-600' }}">${{ number_format($totalBalance, 2) }}</p></div>
</div>

<div class="space-y-4">
    @forelse($fees as $fee)
        <div class="card p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('fees.show', $fee) }}" class="font-bold text-slate-900 hover:text-indigo-600">{{ $fee->title }}</a>
                        <x-status-badge :status="$fee->status" />
                    </div>
                    <p class="text-xs text-slate-500 mt-1 font-mono">{{ $fee->invoice_number }} &bull; Due: {{ $fee->due_date->format('M d, Y') }}</p>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-slate-900">${{ number_format($fee->net_amount, 2) }}</div>
                    <div class="text-xs {{ $fee->balance > 0 ? 'text-amber-600' : 'text-emerald-600' }} font-semibold">Balance: ${{ number_format($fee->balance, 2) }}</div>
                </div>
            </div>
            @if($fee->payments->isNotEmpty())
                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap gap-2">
                    @foreach($fee->payments as $pay)
                        <a href="{{ route('fees.receipt', $pay) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1.5 text-xs font-semibold">
                            Receipt {{ $pay->receipt_number }} (${{ number_format($pay->amount, 2) }})
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <div class="card p-10 text-center text-sm text-slate-400">No fee invoices found.</div>
    @endforelse
</div>
@endsection
