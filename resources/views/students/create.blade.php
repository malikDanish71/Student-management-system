@extends('layouts.app')

@section('title', 'Register Student')
@section('header', 'Register New Student')
@section('subheader', 'Create student login account, academic record, and guardian details')

@section('header-actions')
    <a href="{{ route('students.index') }}" class="btn-secondary text-xs">Back to Students</a>
@endsection

@section('content')
<form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" class="card p-6 space-y-6">
    @csrf
    <div>
        <h2 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100 mb-4">Account &amp; Personal Information</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Password (default: password)</label>
                <input type="password" name="password" placeholder="Leave blank for default" class="form-input">
            </div>
            <div>
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Gender *</label>
                <select name="gender" required class="form-input">
                    <option value="male" @selected(old('gender') === 'male')>Male</option>
                    <option value="female" @selected(old('gender') === 'female')>Female</option>
                    <option value="other" @selected(old('gender') === 'other')>Other</option>
                </select>
            </div>
            <div>
                <label class="form-label">Blood Group</label>
                <select name="blood_group" class="form-input">
                    <option value="">Select</option>
                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                        <option value="{{ $bg }}" @selected(old('blood_group') === $bg)>{{ $bg }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Address</label>
                <input type="text" name="address" value="{{ old('address') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Profile Photo</label>
                <input type="file" name="avatar" accept="image/*" class="form-input text-xs">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100 mb-4">Academic Details</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="form-label">Roll Number *</label>
                <input type="text" name="roll_number" value="{{ old('roll_number') }}" placeholder="e.g. 10A-07" required class="form-input">
            </div>
            <div>
                <label class="form-label">Admission Number *</label>
                <input type="text" name="admission_number" value="{{ old('admission_number') }}" placeholder="e.g. ADM-2026-025" required class="form-input">
            </div>
            <div>
                <label class="form-label">Class &amp; Section *</label>
                <select name="school_class_id" required class="form-input">
                    <option value="">Select class</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" @selected(old('school_class_id') == $cls->id)>{{ $cls->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Admission Date</label>
                <input type="date" name="admission_date" value="{{ old('admission_date', date('Y-m-d')) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Status *</label>
                <select name="status" required class="form-input">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="graduated">Graduated</option>
                </select>
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100 mb-4">Guardian Information</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Guardian Name</label>
                <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Guardian Phone</label>
                <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Guardian Email</label>
                <input type="email" name="guardian_email" value="{{ old('guardian_email') }}" class="form-input">
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="{{ route('students.index') }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">Register Student</button>
    </div>
</form>
@endsection
