<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Internship;

class MatchingService
{
    public function calculateScore(Student $student, Internship $internship): float
    {
        // SkillMatch = (student skills that are also required) / (required skills)
        // If internship requires no skills, use 1
        $skillMatch = $this->calculateSkillMatch($student, $internship);

        // DepartmentMatch = 1 if equal (case-insensitive), else 0
        $departmentMatch = $this->calculateDepartmentMatch($student, $internship);

        // GPAScore = GPA / 4.0, capped at 1. Handle missing GPA safely.
        $gpaScore = $this->calculateGpaScore($student);

        // LocationMatch = 1 if equal (case-insensitive), else 0. Handle nulls safely.
        $locationMatch = $this->calculateLocationMatch($student, $internship);

        // Availability = 1 if student's available_from is on or before internship start_date, else 0. Handle nulls safely.
        $availability = $this->calculateAvailability($student, $internship);

        // Score = 0.50 x SkillMatch + 0.20 x DepartmentMatch + 0.15 x GPAScore + 0.10 x LocationMatch + 0.05 x Availability
        $score = (0.50 * $skillMatch)
            + (0.20 * $departmentMatch)
            + (0.15 * $gpaScore)
            + (0.10 * $locationMatch)
            + (0.05 * $availability);

        // Return score out of 100
        return round($score * 100, 2);
    }

    protected function calculateSkillMatch(Student $student, Internship $internship): float
    {
        $requiredSkills = $internship->skills->pluck('id')->toArray();
        
        if (empty($requiredSkills)) {
            return 1.0;
        }

        $studentSkillIds = $student->skills->pluck('id')->toArray();
        $matchingSkills = array_intersect($requiredSkills, $studentSkillIds);

        return count($matchingSkills) / count($requiredSkills);
    }

    protected function calculateDepartmentMatch(Student $student, Internship $internship): float
    {
        if (!$student->department || !$internship->department) {
            return 0.0;
        }

        return strcasecmp($student->department, $internship->department) === 0 ? 1.0 : 0.0;
    }

    protected function calculateGpaScore(Student $student): float
    {
        if (!$student->gpa) {
            return 0.0;
        }

        return min($student->gpa / 4.0, 1.0);
    }

    protected function calculateLocationMatch(Student $student, Internship $internship): float
    {
        if (!$student->preferred_location || !$internship->location) {
            return 0.0;
        }

        return strcasecmp($student->preferred_location, $internship->location) === 0 ? 1.0 : 0.0;
    }

    protected function calculateAvailability(Student $student, Internship $internship): float
    {
        if (!$student->available_from || !$internship->start_date) {
            return 0.0;
        }

        $availableFrom = \Carbon\Carbon::parse($student->available_from);
        $startDate = \Carbon\Carbon::parse($internship->start_date);

        return $availableFrom->lte($startDate) ? 1.0 : 0.0;
    }

    public function getRecommendedInternships(Student $student, int $limit = 10)
    {
        $openInternships = Internship::where('status', 'open')
            ->where('deadline', '>=', now()->toDateString())
            ->with('skills', 'company')
            ->get();

        $scored = $openInternships->map(function ($internship) use ($student) {
            $score = $this->calculateScore($student, $internship);
            $internship->match_score = $score;
            return $internship;
        });

        return $scored->sortByDesc('match_score')->take($limit)->values();
    }
}