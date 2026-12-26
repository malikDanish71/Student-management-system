<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Announcement::with('author')->latest('published_at');

        if (! $user->isAdmin()) {
            $query->whereIn('target_role', ['all', $user->role]);
        }

        $announcements = $query->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:2000'],
            'target_role' => ['required', 'in:all,teacher,student'],
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'target_role' => $validated['target_role'],
            'created_by' => $request->user()->id,
            'published_at' => now(),
        ]);

        return redirect()->route('announcements.index')->with('success', 'Announcement published.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Announcement deleted.');
    }
}
