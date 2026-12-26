@extends('layouts.app')

@section('title', 'Add Teacher')
@section('header', 'Add New Teacher')
@section('subheader', 'Create faculty account and employment details')

@section('content')
<form method="POST" action="{{ route('teachers.store') }}" class="card p-6 space-y-5">
    @csrf
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div><label class="form-label">Full Name *</label><input type="text" name="name" value="{{ old('name') }}" required class="form-input"></div>
        <div><label class="form-label">Email *</label><input type="email" name="email" value="{{ old('email') }}" required class="form-input"></div>
        <div><label class="form-label">Password (default: password)</label><input type="password" name="password" class="form-input"></div>
        <div><label class="form-label">Employee ID *</label><input type="text" name="employee_id" value="{{ old('employee_id') }}" placeholder="EMP-1005" required class="form-input"></div>
        <div><label class="form-label">Qualification</label><input type="text" name="qualification" value="{{ old('qualification') }}" placeholder="M.Sc. Mathematics" class="form-input"></div>
        <div><label class="form-label">Specialization</label><input type="text" name="specialization" value="{{ old('specialization') }}" placeholder="Mathematics" class="form-input"></div>
        <div><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone') }}" class="form-input"></div>
        <div><label class="form-label">Joining Date</label><input type="date" name="joining_date" value="{{ old('joining_date', date('Y-m-d')) }}" class="form-input"></div>
        <div><label class="form-label">Salary</label><input type="number" step="0.01" name="salary" value="{{ old('salary', 0) }}" class="form-input"></div>
        <div>
            <label class="form-label">Status *</label>
            <select name="status" required class="form-input">
                <option value="active">Active</option>
                <option value="on_leave">On Leave</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="sm:col-span-2"><label class="form-label">Address</label><input type="text" name="address" value="{{ old('address') }}" class="form-input"></div>
    </div>
    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="{{ route('teachers.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">Save Teacher</button>
    </div>
</form>
@endsection
