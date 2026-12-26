@extends('layouts.app')

@section('title', 'Edit Teacher')
@section('header', 'Edit Teacher')
@section('subheader', $teacher->user->name . ' • ' . $teacher->employee_id)

@section('content')
<form method="POST" action="{{ route('teachers.update', $teacher) }}" class="card p-6 space-y-5">
    @csrf @method('PUT')
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div><label class="form-label">Full Name *</label><input type="text" name="name" value="{{ old('name', $teacher->user->name) }}" required class="form-input"></div>
        <div><label class="form-label">Email *</label><input type="email" name="email" value="{{ old('email', $teacher->user->email) }}" required class="form-input"></div>
        <div><label class="form-label">New Password (optional)</label><input type="password" name="password" class="form-input"></div>
        <div><label class="form-label">Employee ID *</label><input type="text" name="employee_id" value="{{ old('employee_id', $teacher->employee_id) }}" required class="form-input"></div>
        <div><label class="form-label">Qualification</label><input type="text" name="qualification" value="{{ old('qualification', $teacher->qualification) }}" class="form-input"></div>
        <div><label class="form-label">Specialization</label><input type="text" name="specialization" value="{{ old('specialization', $teacher->specialization) }}" class="form-input"></div>
        <div><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $teacher->user->phone) }}" class="form-input"></div>
        <div><label class="form-label">Joining Date</label><input type="date" name="joining_date" value="{{ old('joining_date', $teacher->joining_date?->format('Y-m-d')) }}" class="form-input"></div>
        <div><label class="form-label">Salary</label><input type="number" step="0.01" name="salary" value="{{ old('salary', $teacher->salary) }}" class="form-input"></div>
        <div>
            <label class="form-label">Status *</label>
            <select name="status" required class="form-input">
                <option value="active" @selected(old('status', $teacher->status) === 'active')>Active</option>
                <option value="on_leave" @selected(old('status', $teacher->status) === 'on_leave')>On Leave</option>
                <option value="inactive" @selected(old('status', $teacher->status) === 'inactive')>Inactive</option>
            </select>
        </div>
        <div class="sm:col-span-2"><label class="form-label">Address</label><input type="text" name="address" value="{{ old('address', $teacher->user->address) }}" class="form-input"></div>
    </div>
    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="{{ route('teachers.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">Update Teacher</button>
    </div>
</form>
@endsection
