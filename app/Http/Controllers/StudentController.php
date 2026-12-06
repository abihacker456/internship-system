<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use App\Models\LogbookEntry;
use App\Models\Placement;
use App\Models\Skill;
use App\Models\Student;
use App\Services\MatchingService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    protected MatchingService $matchingService;

    public function __construct(MatchingService $matchingService)
    {
        $this->matchingService = $matchingService;
    }

    public function dashboard()
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('student.profile')->with('error', 'Please complete your profile first.');
        }

        $applicationsCount = $student->applications()->count();
        $hasPlacement = $student->placement()->exists();
        $logbookCount = $hasPlacement ? $student->placement->logbookEntries()->count() : 0;
        $profileComplete = $this->isProfileComplete($student);

        $recommended = $this->matchingService->getRecommendedInternships($student, 5);

        $recentApplications = $student->applications()
            ->with(['internship.company'])
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'applicationsCount',
            'hasPlacement',
            'logbookCount',
            'profileComplete',
            'recommended',
            'recentApplications'
        ));
    }

    public function profile()
    {
        $student = Auth::user()->student;

        if (!$student) {
            $student = new Student(['user_id' => Auth::id()]);
        } else {
            $student->load('skills');
        }

        $skills = Skill::orderBy('name')->get();
        $selectedSkills = $student->skills ? $student->skills->pluck('id')->toArray() : [];

        return view('student.profile', compact('student', 'skills', 'selectedSkills'));
    }

    public function updateProfile(Request $request)
    {
        $student = Auth::user()->student;

        if (!$student) {
            $student = new Student(['user_id' => Auth::id()]);
        }

        $request->validate([
            'student_no' => 'required|string|max:20|unique:students,student_no,' . $student->id,
            'department' => 'required|string|max:100',
            'gpa' => 'nullable|numeric|between:0,4.0',
            'preferred_location' => 'nullable|string|max:100',
            'available_from' => 'nullable|date',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
            'skills' => 'array',
            'skills.*' => 'exists:skills,id',
        ]);

        $data = $request->only([
            'student_no', 'department', 'gpa', 'preferred_location', 'available_from'
        ]);

        if ($request->hasFile('cv')) {
            // Remove the previous CV so private storage does not grow forever.
            if ($student->cv_path && Storage::disk('private')->exists($student->cv_path)) {
                Storage::disk('private')->delete($student->cv_path);
            }

            $data['cv_path'] = $request->file('cv')->store('cvs', 'private');
        }

        $student->fill($data);
        $student->user_id = Auth::id();
        $student->save();

        $student->skills()->sync($request->skills ?? []);

        // Recalculate pending/shortlisted applications with the updated profile.
        foreach ($student->applications()->whereIn('status', ['pending', 'shortlisted'])->with('internship.skills')->get() as $application) {
            $application->update([
                'match_score' => $this->matchingService->calculateScore($student->load('skills'), $application->internship),
            ]);
        }

        return redirect()->route('student.profile')->with('success', 'Profile updated successfully.');
    }

    public function downloadCv()
    {
        $student = Auth::user()->student;

        if (!$student || !$student->cv_path || !Storage::disk('private')->exists($student->cv_path)) {
            abort(404, 'CV not found.');
        }

        return Storage::disk('private')->download(
            $student->cv_path,
            'CV-' . $student->student_no . '.pdf'
        );
    }

    public function internships(Request $request)
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('student.profile')->with('error', 'Please complete your profile first.');
        }

        $query = Internship::where('status', 'open')
            ->where('deadline', '>=', now()->toDateString())
            ->with(['company', 'skills']);

        // Filters
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        // Score every open internship for this student and show the strongest matches first.
        $scored = $query->get()->each(function ($internship) use ($student) {
            $internship->match_score = $this->matchingService->calculateScore($student, $internship);
        })->sortByDesc('match_score')->values();

        $page = Paginator::resolveCurrentPage();
        $perPage = 10;
        $internships = new LengthAwarePaginator(
            $scored->slice(($page - 1) * $perPage, $perPage)->values(),
            $scored->count(),
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        $departments = Internship::where('status', 'open')->distinct()->pluck('department');
        $locations = Internship::where('status', 'open')->distinct()->pluck('location');

        return view('student.internships', compact('internships', 'departments', 'locations'));
    }

    public function internshipDetail(Internship $internship)
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('student.profile')->with('error', 'Please complete your profile first.');
        }

        $matchScore = $this->matchingService->calculateScore($student, $internship);
        $hasApplied = $student->applications()->where('internship_id', $internship->id)->exists();

        return view('student.internship-detail', compact('internship', 'matchScore', 'hasApplied'));
    }

    public function apply(Request $request, Internship $internship)
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('student.profile')->with('error', 'Please complete your profile first.');
        }

        if ($student->placement()->where('status', 'active')->exists()) {
            return back()->with('error', 'You already have an active placement and cannot apply to more internships.');
        }

        if (!$internship->isOpen()) {
            return back()->with('error', 'This internship is no longer accepting applications.');
        }

        $existing = $student->applications()->where('internship_id', $internship->id)->first();
        if ($existing) {
            return back()->with('error', 'You have already applied to this internship.');
        }

        $matchScore = $this->matchingService->calculateScore($student, $internship);

        Application::create([
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'match_score' => $matchScore,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Application submitted successfully!');
    }

    public function withdraw(Application $application)
    {
        $student = Auth::user()->student;

        if (!$student || $application->student_id !== $student->id) {
            abort(403);
        }

        if (!in_array($application->status, ['pending', 'shortlisted'])) {
            return back()->with('error', 'Cannot withdraw this application.');
        }

        $application->update(['status' => 'withdrawn']);

        return back()->with('success', 'Application withdrawn.');
    }

    public function applications()
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('student.profile')->with('error', 'Please complete your profile first.');
        }

        $applications = $student->applications()
            ->with(['internship.company', 'internship.skills'])
            ->latest()
            ->paginate(10);

        return view('student.applications', compact('applications'));
    }

    public function logbook()
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('student.profile')->with('error', 'Please complete your profile first.');
        }

        $placement = $student->placement;

        if (!$placement) {
            return view('student.logbook', ['placement' => null]);
        }

        $entries = $placement->logbookEntries()->orderBy('week_no')->get();
        $evaluations = $placement->evaluations()->with('evaluator')->latest()->get();

        return view('student.logbook', compact('placement', 'entries', 'evaluations'));
    }

    protected function isProfileComplete(Student $student): bool
    {
        return !empty($student->student_no)
            && !empty($student->department)
            && !empty($student->gpa)
            && !empty($student->preferred_location)
            && !empty($student->available_from)
            && !empty($student->cv_path);
    }

    public function storeLogbookEntry(Request $request)
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('student.profile')->with('error', 'Please complete your profile first.');
        }

        $placement = $student->placement;

        if (!$placement || $placement->status !== 'active') {
            return back()->with('error', 'No active placement found.');
        }

        $request->validate([
            'week_no' => 'required|integer|min:1|max:52|unique:logbook_entries,week_no,NULL,id,placement_id,' . $placement->id,
            'activities' => 'required|string',
        ]);

        LogbookEntry::create([
            'placement_id' => $placement->id,
            'week_no' => $request->week_no,
            'activities' => $request->activities,
        ]);

        return back()->with('success', 'Logbook entry added successfully.');
    }
}