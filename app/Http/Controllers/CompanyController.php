<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use App\Models\Placement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function dashboard()
    {
        $company = Auth::user()->company;

        if (!$company) {
            return redirect()->route('company.profile')->with('error', 'Please complete your company profile first.');
        }

        $internships = $company->internships()->withCount('applications')->latest()->get();

        $activeInternships = $internships->where('status', 'open')->count();
        $totalApplications = $internships->sum('applications_count');
        $pendingApplications = Application::whereHas('internship', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })->where('status', 'pending')->count();
        $acceptedApplications = Application::whereHas('internship', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })->where('status', 'accepted')->count();

        $placements = Placement::whereHas('internship', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })->with(['student.user', 'internship', 'evaluations'])->latest()->get();

        return view('company.dashboard', compact(
            'internships',
            'activeInternships',
            'totalApplications',
            'pendingApplications',
            'acceptedApplications',
            'placements'
        ));
    }

    public function updateProfile(Request $request)
    {
        $company = Auth::user()->company;

        if (!$company) {
            return back()->with('error', 'Company profile not found.');
        }

        $request->validate([
            'company_name' => 'required|string|max:150',
            'location' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $company->update($request->only(['company_name', 'location', 'description']));

        return back()->with('success', 'Company profile updated successfully.');
    }
}