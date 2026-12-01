<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Student;
use App\Models\Skill;
use App\Models\Internship;
use App\Models\Application;
use App\Models\Placement;
use App\Models\Announcement;
use App\Models\Evaluation;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $stats = [
            'total_students' => Student::count(),
            'total_companies' => Company::count(),
            'pending_companies' => Company::whereHas('user', fn($q) => $q->where('status', 'pending'))->count(),
            'active_internships' => Internship::where('status', 'open')->count(),
            'total_applications' => Application::count(),
            'placed_students' => Placement::where('status', 'active')->count(),
            'unplaced_students' => Student::whereDoesntHave('placement')->count(),
        ];

        $applicationsPerCompany = Company::withCount(['internships' => fn($q) => $q->withCount('applications')])
            ->get()
            ->map(fn($c) => [
                'name' => $c->company_name,
                'applications' => $c->internships->sum('applications_count'),
            ])
            ->sortByDesc('applications')
            ->take(10);

        $internshipsPerDept = Internship::select('department', DB::raw('count(*) as count'))
            ->groupBy('department')
            ->orderByDesc('count')
            ->get();

        $recentActivity = Application::with(['student.user', 'internship.company'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($app) {
                $app->badge_class = $app->badge_class;
                return $app;
            });

        return view('admin.dashboard', compact('stats', 'applicationsPerCompany', 'internshipsPerDept', 'recentActivity'));
    }

    // Companies Management
    public function companies(Request $request)
    {
        $query = Company::with('user');

        if ($request->filled('status')) {
            $query->whereHas('user', fn($q) => $q->where('status', $request->status));
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('company_name', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($q) => $q->where('email', 'like', "%{$request->search}%"));
            });
        }

        $companies = $query->latest()->paginate(15)->withQueryString();

        return view('admin.companies', compact('companies'));
    }

    public function approveCompany(Company $company)
    {
        $company->user->update(['status' => 'active']);

        Notification::create([
            'user_id' => $company->user_id,
            'message' => 'Your company account has been approved! You can now post internships.',
        ]);

        return back()->with('success', 'Company approved successfully.');
    }

    public function rejectCompany(Company $company)
    {
        $company->user->update(['status' => 'suspended']);

        Notification::create([
            'user_id' => $company->user_id,
            'message' => 'Your company account has been rejected. Please contact support for more information.',
        ]);

        return back()->with('success', 'Company rejected.');
    }

    // Users Management
    public function users(Request $request)
    {
        $query = User::with(['student', 'company']);

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function updateUserStatus(Request $request, User $user)
    {
        $request->validate(['status' => 'required|in:pending,active,suspended']);

        $user->update(['status' => $request->status]);

        $messages = [
            'active' => 'Your account has been activated.',
            'suspended' => 'Your account has been suspended.',
            'pending' => 'Your account is pending review.',
        ];

        Notification::create([
            'user_id' => $user->id,
            'message' => $messages[$request->status] ?? 'Your account status has been updated.',
        ]);

        return back()->with('success', 'User status updated.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return back()->with('success', 'User deleted.');
    }

    // Skills Management
    public function skills(Request $request)
    {
        $query = Skill::withCount(['students', 'internships']);

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $skills = $query->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.skills', compact('skills'));
    }

    public function storeSkill(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100|unique:skills,name']);
        Skill::create(['name' => $request->name]);
        return back()->with('success', 'Skill added.');
    }

    public function updateSkill(Request $request, Skill $skill)
    {
        $request->validate(['name' => 'required|string|max:100|unique:skills,name,' . $skill->id]);
        $skill->update(['name' => $request->name]);
        return back()->with('success', 'Skill updated.');
    }

    public function deleteSkill(Skill $skill)
    {
        $skill->delete();
        return back()->with('success', 'Skill deleted.');
    }

    // Placements Management
    public function placements(Request $request)
    {
        $query = Placement::with(['student.user', 'internship.company', 'supervisor']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->whereHas('student.user', fn($q) => $q->where('name', 'like', "%{$request->search}%"))
                  ->orWhereHas('internship', fn($q) => $q->where('title', 'like', "%{$request->search}%"));
        }

        $placements = $query->latest()->paginate(15)->withQueryString();
        $supervisors = User::where('role', 'supervisor')->where('status', 'active')->get();

        return view('admin.placements', compact('placements', 'supervisors'));
    }

    public function createPlacement(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'internship_id' => 'required|exists:internships,id',
            'supervisor_id' => 'nullable|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Check if student already has active placement
        $existing = Placement::where('student_id', $request->student_id)
            ->where('status', 'active')
            ->first();
        if ($existing) {
            return back()->with('error', 'Student already has an active placement.');
        }

        // Check internship slots
        $internship = Internship::find($request->internship_id);
        $acceptedCount = Application::where('internship_id', $internship->id)
            ->where('status', 'accepted')
            ->count();
        if ($acceptedCount >= $internship->slots) {
            return back()->with('error', 'Internship slots are full.');
        }

        $placement = Placement::create($request->only([
            'student_id', 'internship_id', 'supervisor_id', 'start_date', 'end_date'
        ]) + ['status' => 'active']);

        // Update related application to accepted
        Application::where('student_id', $request->student_id)
            ->where('internship_id', $request->internship_id)
            ->update(['status' => 'accepted']);

        // Reject other pending applications for this student
        Application::where('student_id', $request->student_id)
            ->where('internship_id', '!=', $request->internship_id)
            ->whereIn('status', ['pending', 'shortlisted'])
            ->update(['status' => 'rejected']);

        // Notify student
        Notification::create([
            'user_id' => $placement->student->user_id,
            'message' => "You have been placed at {$internship->title} with {$internship->company->company_name}!",
        ]);

        return back()->with('success', 'Placement created successfully.');
    }

    public function updatePlacement(Request $request, Placement $placement)
    {
        $request->validate([
            'supervisor_id' => 'nullable|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,terminated',
        ]);

        $placement->update($request->only(['supervisor_id', 'start_date', 'end_date', 'status']));

        return back()->with('success', 'Placement updated.');
    }

    public function deletePlacement(Placement $placement)
    {
        $placement->delete();
        return back()->with('success', 'Placement deleted.');
    }

    // Announcements
    public function announcements()
    {
        $announcements = Announcement::with('admin')->latest()->paginate(15);
        return view('admin.announcements', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'body' => 'required|string',
        ]);

        Announcement::create([
            'admin_id' => Auth::id(),
            'title' => $request->title,
            'body' => $request->body,
        ]);

        // Notify all active users
        User::where('status', 'active')->chunk(100, function ($users) use ($request) {
            foreach ($users as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'message' => "New announcement: {$request->title}",
                ]);
            }
        });

        return back()->with('success', 'Announcement posted.');
    }

    public function deleteAnnouncement(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }

    // Reports
    public function reports()
    {
        return view('admin.reports');
    }

    public function exportPlacementsPdf()
    {
        $placements = Placement::with(['student.user', 'internship.company', 'supervisor'])
            ->where('status', 'active')
            ->get();

        $pdf = Pdf::loadView('admin.exports.placements', compact('placements'));
        return $pdf->download('placements-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportPlacementsExcel()
    {
        $placements = Placement::with(['student.user', 'internship.company', 'supervisor'])
            ->where('status', 'active')
            ->get();

        $filename = 'placements-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($placements) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Student', 'Student No', 'Department', 'Company', 'Internship',
                'Supervisor', 'Start Date', 'End Date', 'Status',
            ]);

            foreach ($placements as $placement) {
                fputcsv($out, [
                    $placement->student->user->name ?? '',
                    $placement->student->student_no ?? '',
                    $placement->student->department ?? '',
                    $placement->internship->company->company_name ?? '',
                    $placement->internship->title ?? '',
                    $placement->supervisor->name ?? 'Unassigned',
                    optional($placement->start_date)->format('Y-m-d'),
                    optional($placement->end_date)->format('Y-m-d'),
                    ucfirst($placement->status),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    // Evaluations
    public function evaluations(Request $request)
    {
        $query = Evaluation::with([
            'placement.student.user',
            'placement.internship.company',
            'evaluator',
        ]);

        if ($request->filled('role')) {
            $query->where('evaluator_role', $request->role);
        }

        $evaluations = $query->latest()->paginate(20)->withQueryString();

        $averages = Evaluation::select('placement_id', DB::raw('AVG(score) as avg_score'), DB::raw('COUNT(*) as total'))
            ->groupBy('placement_id')
            ->get()
            ->keyBy('placement_id');

        return view('admin.evaluations', compact('evaluations', 'averages'));
    }

    // Auto Placement Algorithm
    public function autoPlacement()
    {
        $unplacedStudents = Student::whereDoesntHave('placement')
            ->whereHas('user', fn($q) => $q->where('status', 'active'))
            ->with('skills')
            ->get();

        $openInternships = Internship::where('status', 'open')
            ->where('deadline', '>=', now()->toDateString())
            ->whereHas('company.user', fn($q) => $q->where('status', 'active'))
            ->with('skills', 'company')
            ->get();

        $placed = 0;
        $matchingService = app(\App\Services\MatchingService::class);

        foreach ($unplacedStudents as $student) {
            $bestMatch = null;
            $bestScore = 0;

            foreach ($openInternships as $internship) {
                // Check if internship has available slots
                $acceptedCount = Application::where('internship_id', $internship->id)
                    ->where('status', 'accepted')
                    ->count();
                if ($acceptedCount >= $internship->slots) {
                    continue;
                }

                $score = $matchingService->calculateScore($student, $internship);
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestMatch = $internship;
                }
            }

            if ($bestMatch && $bestScore >= 50) { // Minimum 50% match
                // Create placement
                Placement::create([
                    'student_id' => $student->id,
                    'internship_id' => $bestMatch->id,
                    'start_date' => $bestMatch->start_date,
                    'status' => 'active',
                ]);

                // Update application
                Application::where('student_id', $student->id)
                    ->where('internship_id', $bestMatch->id)
                    ->update(['status' => 'accepted']);

                // Reject other applications
                Application::where('student_id', $student->id)
                    ->where('internship_id', '!=', $bestMatch->id)
                    ->whereIn('status', ['pending', 'shortlisted'])
                    ->update(['status' => 'rejected']);

                // Notify
                Notification::create([
                    'user_id' => $student->user_id,
                    'message' => "Auto-placed at {$bestMatch->title} with {$bestMatch->company->company_name} (Score: {$bestScore}%)",
                ]);

                $placed++;
            }
        }

        return back()->with('success', "Auto-placement completed. {$placed} students placed.");
    }
}