@extends('layouts.guest')

@section('title', 'Student Registration')

@section('content')
<div class="rounded-3xl overflow-hidden shadow-2xl border border-white/10 bg-white max-w-2xl mx-auto p-8 sm:p-10">
    <div class="flex items-center justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Student Registration</h1>
            <p class="mt-1 text-sm text-slate-500">Create your Olasync SMS student account to get started.</p>
        </div>
        <a href="{{ route('login') }}" class="btn-secondary text-xs">Back to Sign In</a>
    </div>

    @if($errors->any())
        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-5">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Password *</label>
                <input type="password" name="password" required class="form-input">
            </div>
            <div>
                <label class="form-label">Confirm Password *</label>
                <input type="password" name="password_confirmation" required class="form-input">
            </div>
            <div>
                <label class="form-label">Class &amp; Section *</label>
                <select name="school_class_id" required class="form-input">
                    <option value="">Select class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" @selected(old('school_class_id') == $class->id)>{{ $class->full_name }} ({{ $class->academic_year }})</option>
                    @endforeach
                </select>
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
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Guardian Name *</label>
                <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Guardian Phone *</label>
                <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}" required class="form-input">
            </div>
        </div>

        <button type="submit" class="btn-primary w-full py-2.5 text-base">Complete Registration</button>
    </form>
</div>
@endsection
