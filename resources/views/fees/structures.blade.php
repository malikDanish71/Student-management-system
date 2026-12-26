@extends('layouts.app')

@section('title', 'Fee Structures')
@section('header', 'Fee Structures')
@section('subheader', 'Reusable fee templates for quick class-wide invoicing')

@section('header-actions')
    <a href="{{ route('fees.index') }}" class="btn-secondary text-xs">Back to Invoices</a>
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4 content-start">
        @forelse($structures as $st)
            <div class="card p-5">
                <div class="flex justify-between items-start gap-2">
                    <div>
                        <h3 class="font-bold text-slate-900">{{ $st->title }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5 capitalize">{{ str_replace('_', ' ', $st->frequency) }} &bull; {{ $st->schoolClass?->full_name ?? 'All Classes' }}</p>
                    </div>
                    <span class="text-lg font-bold text-indigo-600">${{ number_format($st->amount, 2) }}</span>
                </div>
                @if($st->description)
                    <p class="text-xs text-slate-600 mt-3">{{ $st->description }}</p>
                @endif
                <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center text-xs">
                    <span class="text-slate-400">{{ $st->fees_count }} invoice(s) generated</span>
                    <form method="POST" action="{{ route('fees.structures.destroy', $st) }}" onsubmit="return confirm('Delete this structure?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="font-semibold text-rose-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 card p-10 text-center text-sm text-slate-400">No fee structures created yet.</div>
        @endforelse
    </div>

    <div class="card p-6 h-fit">
        <h2 class="text-base font-bold text-slate-900 mb-4">New Fee Structure</h2>
        <form method="POST" action="{{ route('fees.structures.store') }}" class="space-y-4">
            @csrf
            <div><label class="form-label">Title *</label><input type="text" name="title" placeholder="Sports & Activity Fee" required class="form-input"></div>
            <div><label class="form-label">Amount ($) *</label><input type="number" step="0.01" name="amount" required class="form-input"></div>
            <div>
                <label class="form-label">Frequency *</label>
                <select name="frequency" required class="form-input">
                    <option value="monthly">Monthly</option>
                    <option value="quarterly">Quarterly</option>
                    <option value="semester">Semester</option>
                    <option value="one_time">One Time</option>
                </select>
            </div>
            <div>
                <label class="form-label">Class (optional)</label>
                <select name="school_class_id" class="form-input">
                    <option value="">All Classes</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}">{{ $cls->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="form-label">Description</label><textarea name="description" rows="2" class="form-input"></textarea></div>
            <button type="submit" class="btn-primary w-full">Save Structure</button>
        </form>
    </div>
</div>
@endsection
