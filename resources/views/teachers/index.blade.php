@extends('layouts.app')

@section('title', 'Teachers')
@section('header', 'Teachers & Faculty')
@section('subheader', 'Manage teaching staff, specializations, and class assignments')

@section('header-actions')
    <a href="{{ route('teachers.create') }}" class="btn-primary text-xs">+ Add Teacher</a>
@endsection

@section('content')
<div class="card p-4 mb-6">
    <form method="GET" action="{{ route('teachers.index') }}" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search teacher name, email, employee ID, specialization..." class="form-input">
        <button type="submit" class="btn-primary shrink-0">Search</button>
    </form>
</div>

<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($teachers as $teacher)
        <div class="card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">{{ $teacher->user->initials }}</div>
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $teacher->user->name }}</h3>
                            <p class="text-xs text-slate-500">{{ $teacher->employee_id }} &bull; {{ $teacher->specialization ?: 'Faculty' }}</p>
                        </div>
                    </div>
                    <x-status-badge :status="$teacher->status" />
                </div>
                <div class="mt-4 space-y-1.5 text-xs text-slate-600">
                    <div><strong>Email:</strong> {{ $teacher->user->email }}</div>
                    <div><strong>Phone:</strong> {{ $teacher->user->phone ?: '—' }}</div>
                    <div><strong>Qualification:</strong> {{ $teacher->qualification ?: '—' }}</div>
                    <div><strong>Classes:</strong> {{ $teacher->user->taughtClasses->pluck('full_name')->join(', ') ?: 'None' }}</div>
                    <div><strong>Subjects:</strong> {{ $teacher->user->taughtSubjects->pluck('name')->unique()->join(', ') ?: 'None' }}</div>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center">
                <span class="text-xs font-semibold text-slate-500">Salary: ${{ number_format($teacher->salary, 2) }}</span>
                <div class="space-x-3">
                    <a href="{{ route('teachers.edit', $teacher) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" class="inline" onsubmit="return confirm('Remove this teacher?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="md:col-span-2 xl:col-span-3 card p-10 text-center text-sm text-slate-400">No teachers found.</div>
    @endforelse
</div>

@if($teachers->hasPages())
    <div class="mt-6">{{ $teachers->links() }}</div>
@endif
@endsection
