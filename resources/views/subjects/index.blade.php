@extends('layouts.app')

@section('title', 'Subjects')
@section('header', 'Subjects Management')
@section('subheader', 'Define subjects, codes, max/passing marks, and teachers')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 card overflow-hidden">
        <div class="p-4 border-b border-slate-100">
            <form method="GET" action="{{ route('subjects.index') }}" class="flex gap-3">
                <select name="school_class_id" class="form-input">
                    <option value="">All Classes</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" @selected(request('school_class_id') == $cls->id)>{{ $cls->full_name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary">Filter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="table-th">Subject</th>
                        <th class="table-th">Code</th>
                        <th class="table-th">Class</th>
                        <th class="table-th">Teacher</th>
                        <th class="table-th">Marks</th>
                        <th class="table-th text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($subjects as $sub)
                        <tr>
                            <td class="table-td font-semibold text-slate-900">{{ $sub->name }}</td>
                            <td class="table-td font-mono text-xs">{{ $sub->code }}</td>
                            <td class="table-td">{{ $sub->schoolClass?->full_name }}</td>
                            <td class="table-td text-slate-500">{{ $sub->teacher?->name ?? '—' }}</td>
                            <td class="table-td text-xs">{{ $sub->passing_marks }} / {{ $sub->max_marks }}</td>
                            <td class="table-td text-right">
                                <form method="POST" action="{{ route('subjects.destroy', $sub) }}" onsubmit="return confirm('Delete this subject?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">No subjects found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subjects->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">{{ $subjects->links() }}</div>
        @endif
    </div>

    <div class="card p-6 h-fit">
        <h2 class="text-base font-bold text-slate-900 mb-4">Add New Subject</h2>
        <form method="POST" action="{{ route('subjects.store') }}" class="space-y-4">
            @csrf
            <div><label class="form-label">Subject Name *</label><input type="text" name="name" placeholder="Biology" required class="form-input"></div>
            <div><label class="form-label">Subject Code *</label><input type="text" name="code" placeholder="BIO-10A" required class="form-input"></div>
            <div>
                <label class="form-label">Class *</label>
                <select name="school_class_id" required class="form-input">
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}">{{ $cls->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Teacher</label>
                <select name="teacher_id" class="form-input">
                    <option value="">Unassigned</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Max Marks *</label><input type="number" name="max_marks" value="100" required class="form-input"></div>
                <div><label class="form-label">Passing *</label><input type="number" name="passing_marks" value="40" required class="form-input"></div>
            </div>
            <button type="submit" class="btn-primary w-full">Add Subject</button>
        </form>
    </div>
</div>
@endsection
