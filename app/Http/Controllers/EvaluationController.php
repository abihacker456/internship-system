<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Notification;
use App\Models\Placement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function supervisorForm(Placement $placement)
    {
        $this->authorizeSupervisor($placement);

        $evaluation = $placement->evaluations()
            ->where('evaluator_id', Auth::id())
            ->first();

        $placement->load(['student.user', 'internship.company']);

        return view('evaluations.form', [
            'placement' => $placement,
            'evaluation' => $evaluation,
            'title' => 'Supervisor Evaluation',
            'roleLabel' => 'Supervisor',
            'formAction' => route('supervisor.placements.evaluate.store', $placement),
            'backRoute' => route('supervisor.students'),
        ]);
    }

    public function supervisorStore(Request $request, Placement $placement)
    {
        $this->authorizeSupervisor($placement);

        return $this->saveEvaluation($request, $placement, 'supervisor');
    }

    public function companyForm(Placement $placement)
    {
        $this->authorizeCompany($placement);

        $evaluation = $placement->evaluations()
            ->where('evaluator_id', Auth::id())
            ->first();

        $placement->load(['student.user', 'internship.company']);

        return view('evaluations.form', [
            'placement' => $placement,
            'evaluation' => $evaluation,
            'title' => 'Company Evaluation',
            'roleLabel' => 'Company',
            'formAction' => route('company.placements.evaluate.store', $placement),
            'backRoute' => route('company.dashboard'),
        ]);
    }

    public function companyStore(Request $request, Placement $placement)
    {
        $this->authorizeCompany($placement);

        return $this->saveEvaluation($request, $placement, 'company');
    }

    protected function saveEvaluation(Request $request, Placement $placement, string $role)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'comments' => 'nullable|string|max:2000',
        ]);

        $wasExisting = $placement->evaluations()
            ->where('evaluator_id', Auth::id())
            ->exists();

        Evaluation::updateOrCreate(
            [
                'placement_id' => $placement->id,
                'evaluator_id' => Auth::id(),
            ],
            [
                'evaluator_role' => $role,
                'score' => $request->score,
                'comments' => $request->comments,
            ]
        );

        Notification::create([
            'user_id' => $placement->student->user_id,
            'message' => 'A new ' . ucfirst($role) . ' evaluation (' . $request->score . '/100) was submitted for your placement.',
        ]);

        return redirect()->back()->with('success', 'Evaluation ' . ($wasExisting ? 'updated' : 'submitted') . ' successfully.');
    }

    protected function authorizeSupervisor(Placement $placement)
    {
        if ($placement->supervisor_id !== Auth::id()) {
            abort(403, 'You are not authorized to evaluate this placement.');
        }
    }

    protected function authorizeCompany(Placement $placement)
    {
        $company = Auth::user()->company;

        if (!$company || $placement->internship->company_id !== $company->id) {
            abort(403, 'You are not authorized to evaluate this placement.');
        }
    }
}
