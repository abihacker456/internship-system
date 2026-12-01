<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use App\Models\Notification;
use App\Models\Placement;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompanyInternshipController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;

        if (!$company) {
            return redirect()->route('company.profile')->with('error', 'Please complete your company profile first.');
        }

        $internships = $company->internships()
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('company.internships.index', compact('internships'));
    }

    public function create()
    {
        if (!Auth::user()->company) {
            return redirect()->route('company.profile')->with('error', 'Please complete your company profile first.');
        }

        $skills = Skill::orderBy('name')->get();
        return view('company.internships.create', compact('skills'));
    }

    public function store(Request $request)
    {
        $company = Auth::user()->company;

        if (!$company) {
            return redirect()->route('company.profile')->with('error', 'Please complete your company profile first.');
        }

        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'department' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'slots' => 'required|integer|min:1',
            'start_date' => 'required|date|after_or_equal:today',
            'deadline' => 'required|date|before_or_equal:start_date',
            'skills' => 'array',
            'skills.*' => 'exists:skills,id',
        ]);

        $internship = $company->internships()->create($request->only([
            'title', 'description', 'department', 'location', 'slots', 'start_date', 'deadline'
        ]));

        $internship->skills()->sync($request->skills ?? []);

        return redirect()->route('company.internships.index')->with('success', 'Internship created successfully.');
    }

    public function edit(Internship $internship)
    {
        $this->authorizeCompany($internship);
        $skills = Skill::orderBy('name')->get();
        $selectedSkills = $internship->skills->pluck('id')->toArray();

        return view('company.internships.edit', compact('internship', 'skills', 'selectedSkills'));
    }

    public function update(Request $request, Internship $internship)
    {
        $this->authorizeCompany($internship);

        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'department' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'slots' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'deadline' => 'required|date|before_or_equal:start_date',
            'skills' => 'array',
            'skills.*' => 'exists:skills,id',
        ]);

        $internship->update($request->only([
            'title', 'description', 'department', 'location', 'slots', 'start_date', 'deadline'
        ]));

        $internship->skills()->sync($request->skills ?? []);

        return redirect()->route('company.internships.index')->with('success', 'Internship updated successfully.');
    }

    public function destroy(Internship $internship)
    {
        $this->authorizeCompany($internship);

        if ($internship->applications()->whereIn('status', ['accepted', 'shortlisted'])->exists()) {
            return back()->with('error', 'Cannot delete internship with active applications.');
        }

        $internship->delete();
        return redirect()->route('company.internships.index')->with('success', 'Internship deleted.');
    }

    /**
     * Show all applicants for one of the company's internships.
     */
    public function applicants(Internship $internship)
    {
        $this->authorizeCompany($internship);

        $internship->load('skills');

        $applications = $internship->applications()
            ->with(['student.user', 'student.skills'])
            ->orderByDesc('match_score')
            ->orderByDesc('created_at')
            ->get();

        $acceptedCount = $internship->activePlacementsCount();
        $remainingSlots = $internship->availableSlots();

        return view('company.applicants', compact('internship', 'applications', 'acceptedCount', 'remainingSlots'));
    }

    /**
     * Update an application status (shortlist / accept / reject).
     */
    public function updateApplicationStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:shortlisted,accepted,rejected',
        ]);

        $internship = $application->internship;
        $this->authorizeCompany($internship);

        if ($application->status === 'withdrawn') {
            return back()->with('error', 'The student withdrew this application.');
        }

        $newStatus = $request->status;

        if ($newStatus === 'accepted') {
            $alreadyActive = Placement::where('student_id', $application->student_id)
                ->where('status', 'active')
                ->exists();

            if ($alreadyActive) {
                return back()->with('error', 'This student already has an active placement.');
            }

            $acceptedCount = $internship->activePlacementsCount();

            if ($acceptedCount >= $internship->slots) {
                return back()->with('error', 'All slots for this internship are already filled.');
            }

            // Create the placement while enforcing one active placement per student.
            Placement::create([
                'student_id' => $application->student_id,
                'internship_id' => $internship->id,
                'start_date' => $internship->start_date,
                'status' => 'active',
            ]);

            // Reject the student's other pending applications.
            Application::where('student_id', $application->student_id)
                ->where('id', '!=', $application->id)
                ->whereIn('status', ['pending', 'shortlisted'])
                ->update(['status' => 'rejected']);
        }

        $application->update(['status' => $newStatus]);

        $messages = [
            'shortlisted' => "You have been shortlisted for {$internship->title}.",
            'accepted' => "Congratulations! You have been accepted for {$internship->title} at {$internship->company->company_name}.",
            'rejected' => "Your application for {$internship->title} was not successful this time.",
        ];

        Notification::create([
            'user_id' => $application->student->user_id,
            'message' => $messages[$newStatus],
        ]);

        return back()->with('success', 'Application marked as ' . ucfirst($newStatus) . '.');
    }

    /**
     * Download an applicant's CV (company must own the internship).
     */
    public function downloadApplicantCv(Application $application)
    {
        $this->authorizeCompany($application->internship);

        $student = $application->student;

        if (!$student->cv_path || !Storage::disk('private')->exists($student->cv_path)) {
            abort(404, 'CV not found.');
        }

        return Storage::disk('private')->download(
            $student->cv_path,
            'CV-' . $student->student_no . '.pdf'
        );
    }

    protected function authorizeCompany(Internship $internship)
    {
        $company = Auth::user()->company;

        if (!$company || $internship->company_id !== $company->id) {
            abort(403);
        }
    }
}
