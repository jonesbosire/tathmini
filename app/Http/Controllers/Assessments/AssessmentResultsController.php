<?php

namespace App\Http\Controllers\Assessments;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use Inertia\Inertia;
use Illuminate\Http\Request;

class AssessmentResultsController extends Controller
{
    public function index(Request $request, int $assessmentId)
    {
        $org = $request->user()->currentOrganization();

        $assessment = Assessment::where('organization_id', $org->id)
            ->findOrFail($assessmentId);

        $attempts = AssessmentAttempt::where('assessment_id', $assessment->id)
            ->latest()
            ->get(['id','candidate_name','candidate_email','status','started_at','submitted_at','risk_score','risk_level','created_at']);

        return Inertia::render('Assessments/Results/Index', [
            'assessment' => $assessment->only(['id','title','status']),
            'attempts' => $attempts,
        ]);
    }

    public function show(Request $request, int $assessmentId, int $attemptId)
    {
        $org = $request->user()->currentOrganization();

        $assessment = Assessment::where('organization_id', $org->id)
            ->with(['questions.options' => fn ($q) => $q->orderBy('order')])
            ->findOrFail($assessmentId);

        $attempt = AssessmentAttempt::where('assessment_id', $assessment->id)
            ->findOrFail($attemptId);

        $answers = $attempt->answers()
            ->get()
            ->keyBy('assessment_question_id')
            ->map(fn ($a) => $a->answer);

        return Inertia::render('Assessments/Results/Show', [
            'assessment' => $assessment->only(['id','title','status']),
            'attempt' => $attempt->only(['id','candidate_name','candidate_email','status','started_at','submitted_at']),
            'questions' => $assessment->questions->map(function ($q) {
                return [
                    'id' => $q->id,
                    'type' => $q->type,
                    'prompt' => $q->prompt,
                    'meta' => $q->meta,
                    'options' => $q->options->map(fn ($o) => [
                        'id' => $o->id,
                        'label' => $o->label,
                    ]),
                ];
            })->values(),
            'answers' => $answers,
        ]);
    }
}
