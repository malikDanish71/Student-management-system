@extends('layouts.app')

@section('title', 'Announcements')
@section('header', 'Announcements & Notices')
@section('subheader', 'Campus updates and notices for faculty and students')

@section('content')
<div class="grid {{ auth()->user()->isAdmin() ? 'lg:grid-cols-3' : '' }} gap-6">
    <div class="{{ auth()->user()->isAdmin() ? 'lg:col-span-2' : '' }} space-y-4">
        @forelse($announcements as $note)
            <div class="card p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">{{ $note->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Posted by {{ $note->author?->name ?? 'Admin' }} &bull;
                            {{ $note->published_at?->diffForHumans() ?? $note->created_at->diffForHumans() }} &bull;
                            Audience: <span class="font-semibold capitalize">{{ $note->target_role }}</span>
                        </p>
                    </div>
                    @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('announcements.destroy', $note) }}" onsubmit="return confirm('Delete this announcement?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                        </form>
                    @endif
                </div>
                <p class="mt-3 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $note->body }}</p>
            </div>
        @empty
            <div class="card p-10 text-center text-sm text-slate-400">No announcements published yet.</div>
        @endforelse

        @if($announcements->hasPages())
            <div>{{ $announcements->links() }}</div>
        @endif
    </div>

    @if(auth()->user()->isAdmin())
        <div class="card p-6 h-fit">
            <h2 class="text-base font-bold text-slate-900 mb-4">Publish Notice</h2>
            <form method="POST" action="{{ route('announcements.store') }}" class="space-y-4">
                @csrf
                <div><label class="form-label">Title *</label><input type="text" name="title" required class="form-input"></div>
                <div>
                    <label class="form-label">Target Audience *</label>
                    <select name="target_role" required class="form-input">
                        <option value="all">Everyone (Teachers &amp; Students)</option>
                        <option value="teacher">Teachers Only</option>
                        <option value="student">Students Only</option>
                    </select>
                </div>
                <div><label class="form-label">Message *</label><textarea name="body" rows="4" required class="form-input"></textarea></div>
                <button type="submit" class="btn-primary w-full">Publish Announcement</button>
            </form>
        </div>
    @endif
</div>
@endsection
