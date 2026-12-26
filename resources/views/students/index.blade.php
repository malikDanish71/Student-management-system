@extends('layouts.app')

@section('title', 'Students')
@section('header', 'Student Directory')
@section('subheader', 'Register, search, filter, and manage student profiles')

@section('header-actions')
    <a href="{{ route('students.export', request()->query()) }}" class="btn-secondary text-xs">Export CSV</a>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('students.create') }}" class="btn-primary text-xs">+ Register Student</a>
    @endif
@endsection

@section('content')
<div class="card p-4 mb-6">
    <form method="GET" action="{{ route('students.index') }}" class="grid sm:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, roll no, admission no..." class="form-input sm:col-span-2">
        <select name="school_class_id" class="form-input">
            <option value="">All Classes</option>
            @foreach($classes as $cls)
                <option value="{{ $cls->id }}" @selected(request('school_class_id') == $cls->id)>{{ $cls->full_name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="status" class="form-input">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                <option value="graduated" @selected(request('status') === 'graduated')>Graduated</option>
            </select>
            <button type="submit" class="btn-primary shrink-0">Filter</button>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="table-th">Student</th>
                    <th class="table-th">Roll / Admission</th>
                    <th class="table-th">Class</th>
                    <th class="table-th">Guardian</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($students as $student)
                    <tr class="hover:bg-slate-50/70">
                        <td class="table-td">
                            <div class="flex items-center gap-3">
                                @if($student->user->avatar_url)
                                    <img src="{{ $student->user->avatar_url }}" class="h-9 w-9 rounded-full object-cover" alt="">
                                @else
                                    <div class="h-9 w-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">{{ $student->user->initials }}</div>
                                @endif
                                <div>
                                    <a href="{{ route('students.show', $student) }}" class="font-semibold text-slate-900 hover:text-indigo-600">{{ $student->user->name }}</a>
                                    <div class="text-xs text-slate-500">{{ $student->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="table-td">
                            <div class="font-mono text-xs font-semibold text-slate-800">{{ $student->roll_number }}</div>
                            <div class="font-mono text-[11px] text-slate-400">{{ $student->admission_number }}</div>
                        </td>
                        <td class="table-td font-medium">{{ $student->schoolClass?->full_name }}</td>
                        <td class="table-td">
                            <div class="text-xs font-medium text-slate-800">{{ $student->guardian_name ?: '—' }}</div>
                            <div class="text-[11px] text-slate-500">{{ $student->guardian_phone }}</div>
                        </td>
                        <td class="table-td"><x-status-badge :status="$student->status" /></td>
                        <td class="table-td text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('students.show', $student) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Profile</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('students.edit', $student) }}" class="text-xs font-semibold text-slate-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('students.destroy', $student) }}" class="inline" onsubmit="return confirm('Delete this student and all linked records?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-400">No students matched your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $students->links() }}</div>
    @endif
</div>
@endsection
