@props(['status'])

@php
    $map = [
        'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'present' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'paid' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'pass' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'late' => 'bg-amber-50 text-amber-700 border-amber-200',
        'partial' => 'bg-amber-50 text-amber-700 border-amber-200',
        'on_leave' => 'bg-amber-50 text-amber-700 border-amber-200',
        'ongoing' => 'bg-sky-50 text-sky-700 border-sky-200',
        'excused' => 'bg-sky-50 text-sky-700 border-sky-200',
        'upcoming' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'graduated' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'absent' => 'bg-rose-50 text-rose-700 border-rose-200',
        'overdue' => 'bg-rose-50 text-rose-700 border-rose-200',
        'fail' => 'bg-rose-50 text-rose-700 border-rose-200',
        'unpaid' => 'bg-slate-100 text-slate-700 border-slate-200',
        'inactive' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];
    $key = strtolower((string) $status);
    $classes = $map[$key] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold capitalize {$classes}"]) }}>
    {{ str_replace('_', ' ', $status) }}
</span>
