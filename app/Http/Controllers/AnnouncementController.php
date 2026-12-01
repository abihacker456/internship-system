<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('admin')
            ->latest()
            ->paginate(10);

        return view('announcements.index', compact('announcements'));
    }
}
