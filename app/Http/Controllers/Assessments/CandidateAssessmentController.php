<?php

namespace App\Http\Controllers\Assessments;
use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentAnswer;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CandidateAssessmentController extends Controller
{
    public function intro(Assessment $assessment)
    {
        abort_unless($assessment->status === 'published', 404);

        return Inertia::render('Candidate/Intro', [
            'assessment' => $assessment->only(['id','title','description','time_limit_minutes']),
        ]);
    }

    public function start(Request $request, Assessment $assessment)
{
    abort_unless($assessment->status === 'published', 404);

    $data = $request->validate([
        'name' => ['nullable','string','max:120'],
        'email' => ['nullable','email','max:255'],
    ]);

    $expiresAt = $assessment->time_limit_minutes
        ? now()->addMinutes((int) $assessment->time_limit_minutes)
        : null;

    $attempt = AssessmentAttempt::create([
        'assessment_id' => $assessment->id,
        'candidate_name' => $data['name'] ?? null,
        'candidate_email' => $data['email'] ?? null,
        'started_at' => now(),
        'expires_at' => $expiresAt,
        'status' => 'in_progress',
    ]);

    return redirect()->route('assessments.public.run', [
        'assessment' => $assessment->id,
        'attempt' => $attempt->id,
    ]);
}


    public function run(Assessment $assessment, AssessmentAttempt $attempt)
    {
        abort_unless($assessment->status === 'published', 404);

        abort_unless($attempt->assessment_id === $assessment->id, 404);
        abort_unless($attempt->status === 'in_progress', 404);

        $assessment->load(['questions.options' => fn ($q) => $q->orderBy('order')]);
        
        $attempt->update(['last_seen_at' => now()]);

        $answers = AssessmentAnswer::where('assessment_attempt_id', $attempt->id)
            ->get()
            ->keyBy('assessment_question_id')
            ->map(fn ($a) => $a->answer);

        return Inertia::render('Candidate/Run', [
            'assessment' => $assessment->only(['id','title','time_limit_minutes']),
            'server_now' => now()->toIso8601String(),
            'expires_at' => optional($attempt->expires_at)->toIso8601String(),
            'attempt' => $attempt->only(['id','candidate_name','candidate_email','started_at','status']),
            'questions' => $assessment->questions->map(function ($q) {
                return [
                    'id' => $q->id,
                    'type' => $q->type,
                    'prompt' => $q->prompt,
                    'required' => $q->required,
                    'meta' => $q->meta,
                    'options' => $q->options->map(fn ($o) => [
                        'id' => $o->id,
                        'label' => $o->label,
                        'order' => $o->order,
                    ]),
                ];
            })->values(),
            'answers' => $answers,
        ]);
    }

    public function save(Request $request, Assessment $assessment, AssessmentAttempt $attempt)
    {
        abort_unless($assessment->status === 'published', 404);

        abort_unless($attempt->assessment_id === $assessment->id, 404);
        abort_unless($attempt->status === 'in_progress', 403);

        if ($attempt->expires_at && now()->greaterThan($attempt->expires_at)) {
            return response()->json(['ok' => false, 'expired' => true], 423);
        }
        $attempt->update(['last_seen_at' => now()]);

        $data = $request->validate([
            'question_id' => ['required','integer','exists:assessment_questions,id'],
            'answer' => ['nullable'],
        ]);

        // Ensure question belongs to this assessment
        $belongs = $assessment->questions()->where('id', $data['question_id'])->exists();
        abort_unless($belongs, 403);

        AssessmentAnswer::updateOrCreate(
            [
                'assessment_attempt_id' => $attempt->id,
                'assessment_question_id' => $data['question_id'],
            ],
            [
                'answer' => $data['answer'],
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function submit(Request $request, Assessment $assessment, AssessmentAttempt $attempt)
    {
        abort_unless($assessment->status === 'published', 404);

        abort_unless($attempt->assessment_id === $assessment->id, 404);
        abort_unless($attempt->status === 'in_progress', 403);

        $attempt->update([
            'submitted_at' => now(),
            'status' => 'submitted',
        ]);

        $scorer = new \App\Services\AssessmentRiskScorer();
        $result = $scorer->score($attempt);

        $attempt->update([
            'risk_score' => $result['score'],
            'risk_level' => $result['level'],
        ]);


        return Inertia::render('Candidate/Completed', [
            'assessment' => $assessment->only(['title']),
        ]);
    }

    public function event(Request $request, Assessment $assessment, AssessmentAttempt $attempt)
{
    abort_unless($assessment->status === 'published', 404);
    abort_unless($attempt->assessment_id === $assessment->id, 404);
    abort_unless($attempt->status === 'in_progress', 403);

    if ($attempt->expires_at && now()->greaterThan($attempt->expires_at)) {
        return response()->json(['ok' => false, 'expired' => true], 423);
    }

    $data = $request->validate([
        'type' => ['required','string','max:50'],
        'meta' => ['nullable','array'],
        'occurred_at' => ['nullable','date'],
    ]);

    \App\Models\AssessmentAttemptEvent::create([
        'assessment_attempt_id' => $attempt->id,
        'type' => $data['type'],
        'meta' => $data['meta'] ?? null,
        'occurred_at' => $data['occurred_at'] ?? now(),
    ]);

    return response()->json(['ok' => true]);
}

}
