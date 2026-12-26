@extends('layouts.app')

@section('title', 'Receipt ' . $payment->receipt_number)
@section('header', 'Payment Receipt')
@section('subheader', $payment->receipt_number)

@section('header-actions')
    <button type="button" onclick="window.print()" class="btn-primary text-xs">Print Receipt</button>
@endsection

@section('content')
<div class="card print-full max-w-2xl mx-auto p-8 sm:p-10">
    <div class="flex items-start justify-between border-b-2 border-emerald-600 pb-5 mb-6">
        <div>
            <div class="text-2xl font-bold text-slate-900">Olasync SMS</div>
            <div class="text-sm text-slate-500">Official Fee Payment Receipt</div>
        </div>
        <div class="text-right">
            <div class="font-mono text-sm font-bold text-emerald-700">{{ $payment->receipt_number }}</div>
            <div class="text-xs text-slate-500">Date: {{ $payment->payment_date->format('M d, Y') }}</div>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-4 text-sm bg-slate-50 rounded-xl p-4 mb-6">
        <div><span class="text-slate-500">Received From:</span> <strong class="block text-slate-900">{{ $payment->fee->student->user->name }}</strong></div>
        <div><span class="text-slate-500">Roll / Class:</span> <strong class="block text-slate-900">{{ $payment->fee->student->roll_number }} &bull; {{ $payment->fee->student->schoolClass->full_name }}</strong></div>
        <div><span class="text-slate-500">Invoice Number:</span> <strong class="block font-mono text-slate-900">{{ $payment->fee->invoice_number }}</strong></div>
        <div><span class="text-slate-500">Payment Method:</span> <strong class="block capitalize text-slate-900">{{ str_replace('_', ' ', $payment->payment_method) }}</strong></div>
    </div>

    <table class="w-full border border-slate-200 text-sm mb-6">
        <thead class="bg-slate-900 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Description</th>
                <th class="px-4 py-3 text-right">Amount Paid</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="px-4 py-4">
                    <div class="font-semibold text-slate-900">{{ $payment->fee->title }}</div>
                    @if($payment->reference_no)<div class="text-xs text-slate-500">Ref: {{ $payment->reference_no }}</div>@endif
                    @if($payment->notes)<div class="text-xs text-slate-500">{{ $payment->notes }}</div>@endif
                </td>
                <td class="px-4 py-4 text-right text-lg font-bold text-emerald-700">${{ number_format($payment->amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="flex justify-between text-xs text-slate-500 border-t border-slate-200 pt-4">
        <div>Remaining Invoice Balance: <strong class="text-slate-800">${{ number_format($payment->fee->balance, 2) }}</strong></div>
        <div>Recorded By: <strong class="text-slate-800">{{ $payment->recorder?->name ?? 'Admin' }}</strong></div>
    </div>
</div>
@endsection
