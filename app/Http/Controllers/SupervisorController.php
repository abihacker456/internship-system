<?php

namespace App\Http\Controllers;

use App\Models\LogbookEntry;
use App\Models\Placement;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupervisorController extends Controller
{
    public function dashboard()
    {
        $supervisor = Auth::user();

        $placements = Placement::where('supervisor_id', $supervisor->id)
            ->where('status', 'active')
            ->with(['student.user', 'internship.company', 'logbookEntries'])
            ->get();

        $students = $placements->pluck('student');

        $assignedStudents = $students->count();
        $pendingLogbooks = 0;
        $completedReviews = 0;
        $overdueLogbooks = 0;

        foreach ($placements as $placement) {
            $entries = $placement->logbookEntries;
            $pendingLogbooks += $entries->where('supervisor_comment', null)->count();
            $completedReviews += $entries->where('supervisor_comment', '!=', null)->count();

            // Check for overdue (entries older than 7 days without comment)
            $overdueLogbooks += $entries->where('supervisor_comment', null)
                ->where('created_at', '<', now()->subDays(7))
                ->count();
        }

        return view('supervisor.dashboard', compact(
            'students',
            'assignedStudents',
            'pendingLogbooks',
            'completedReviews',
            'overdueLogbooks'
        ));
    }

    public function students()
    {
        $supervisor = Auth::user();

        $students = Student::whereHas('placement', function ($q) use ($supervisor) {
            $q->where('supervisor_id', $supervisor->id)
              ->where('status', 'active');
        })->with(['user', 'placement.internship.company'])->get();

        return view('supervisor.students', compact('students'));
    }

    public function logbook(Placement $placement)
    {
        $this->authorizeSupervisor($placement);

        $entries = $placement->logbookEntries()->orderBy('week_no')->get();

        return view('supervisor.logbook', compact('placement', 'entries'));
    }

    public function addComment(Request $request, LogbookEntry $entry)
    {
        $this->authorizeSupervisor($entry->placement);

        $request->validate([
            'comment' => 'required|string',
        ]);

        $entry->update(['supervisor_comment' => $request->comment]);

        // Notify student
        \App\Models\Notification::create([
            'user_id' => $entry->placement->student->user_id,
            'message' => "Your supervisor has reviewed your Week {$entry->week_no} logbook entry.",
        ]);

        return back()->with('success', 'Comment added successfully.');
    }

    protected function authorizeSupervisor(Placement $placement)
    {
        if ($placement->supervisor_id !== Auth::id()) {
            abort(403, 'You are not authorized to view this logbook.');
        }
    }
}