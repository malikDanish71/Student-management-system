@extends('layouts.app')

@section('title', 'Account Settings')
@section('header', 'Account Settings')
@section('subheader', 'Manage your profile information and password')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 card p-6">
        <h2 class="text-base font-bold text-slate-900 mb-5">Profile Information</h2>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover ring-2 ring-indigo-100">
                @else
                    <div class="h-16 w-16 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl font-bold">{{ $user->initials }}</div>
                @endif
                <div>
                    <label class="form-label">Profile Photo</label>
                    <input type="file" name="avatar" accept="image/*" class="text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Role</label>
                    <input type="text" value="{{ ucfirst($user->role) }}" disabled class="form-input bg-slate-50 text-slate-500">
                </div>
            </div>

            <div>
                <label class="form-label">Address</label>
                <textarea name="address" rows="2" class="form-input">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>

    <div class="card p-6 h-fit">
        <h2 class="text-base font-bold text-slate-900 mb-5">Change Password</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" required class="form-input">
            </div>
            <div>
                <label class="form-label">New Password</label>
                <input type="password" name="password" required class="form-input">
            </div>
            <div>
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" required class="form-input">
            </div>
            <button type="submit" class="btn-secondary w-full">Update Password</button>
        </form>
    </div>
</div>
@endsection
