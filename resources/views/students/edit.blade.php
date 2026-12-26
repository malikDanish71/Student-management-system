@extends('layouts.app')

@section('title', 'Edit Student')
@section('header', 'Edit Student Profile')
@section('subheader', $student->user->name . ' • ' . $student->roll_number)

@section('header-actions')
    <a href="{{ route('students.show', $student) }}" class="btn-secondary text-xs">View Profile</a>
@endsection

@section('content')
<form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data" class="card p-6 space-y-6">
    @csrf
    @method('PUT')
    <div>
        <h2 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100 mb-4">Account &amp; Personal Information</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $student->user->name) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $student->user->email) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Reset Password (optional)</label>
                <input type="password" name="password" placeholder="Leave blank to keep current" class="form-input">
            </div>
            <div>
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $student->user->phone) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Gender *</label>
                <select name="gender" required class="form-input">
                    <option value="male" @selected(old('gender', $student->gender) === 'male')>Male</option>
                    <option value="female" @selected(old('gender', $student->gender) === 'female')>Female</option>
                    <option value="other" @selected(old('gender', $student->gender) === 'other')>Other</option>
                </select>
            </div>
            <div>
                <label class="form-label">Blood Group</label>
                <select name="blood_group" class="form-input">
                    <option value="">Select</option>
                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                        <option value="{{ $bg }}" @selected(old('blood_group', $student->blood_group) === $bg)>{{ $bg }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Address</label>
                <input type="text" name="address" value="{{ old('address', $student->user->address) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Replace Photo</label>
                <input type="file" name="avatar" accept="image/*" class="form-input text-xs">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100 mb-4">Academic Details</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="form-label">Roll Number *</label>
                <input type="text" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Admission Number *</label>
                <input type="text" name="admission_number" value="{{ old('admission_number', $student->admission_number) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Class &amp; Section *</label>
                <select name="school_class_id" required class="form-input">
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" @selected(old('school_class_id', $student->school_class_id) == $cls->id)>{{ $cls->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Admission Date</label>
                <input type="date" name="admission_date" value="{{ old('admission_date', $student->admission_date?->format('Y-m-d')) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Status *</label>
                <select name="status" required class="form-input">
                    <option value="active" @selected(old('status', $student->status) === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $student->status) === 'inactive')>Inactive</option>
                    <option value="graduated" @selected(old('status', $student->status) === 'graduated')>Graduated</option>
                </select>
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100 mb-4">Guardian Information</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Guardian Name</label>
                <input type="text" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Guardian Phone</label>
                <input type="text" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Guardian Email</label>
                <input type="email" name="guardian_email" value="{{ old('guardian_email', $student->guardian_email) }}" class="form-input">
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="{{ route('students.show', $student) }}" class="btn-secondary">Cancel</a>
        <button type="submit" class="btn-primary">Update Student</button>
    </div>
</form>
@endsection
