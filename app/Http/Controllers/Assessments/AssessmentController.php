<?php

namespace App\Http\Controllers\Assessments;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $org = $request->user()->currentOrganization();

        $assessments = Assessment::query()
            ->where('organization_id', $org->id)
            ->latest()
            ->get(['id','title','status','time_limit_minutes','created_at']);

        return Inertia::render('Assessments/Index', [
            'assessments' => $assessments,
        ]);
    }

    public function create()
    {
        return Inertia::render('Assessments/Create');
    }

    public function store(Request $request)
    {
        $org = $request->user()->currentOrganization();

        $data = $request->validate([
            'title' => ['required','string','min:3','max:120'],
            'description' => ['nullable','string','max:2000'],
            'time_limit_minutes' => ['nullable','integer','min:1','max:600'],
        ]);

        $assessment = Assessment::create([
            'organization_id' => $org->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'time_limit_minutes' => $data['time_limit_minutes'] ?? null,
            'status' => 'draft',
            'settings' => [],
        ]);

        return redirect()->route('assessments.builder', $assessment->id);
    }

    public function builder(Request $request, int $assessmentId)
    {
        $org = $request->user()->currentOrganization();

        $assessment = Assessment::where('organization_id', $org->id)
            ->with(['questions.options'])
            ->findOrFail($assessmentId);

        return Inertia::render('Assessments/Builder', [
            'assessment' => $assessment,
        ]);
    }

    public function publish(Request $request, int $assessmentId)
{
    $org = $request->user()->currentOrganization();

    $assessment = Assessment::where('organization_id', $org->id)
        ->withCount('questions')
        ->findOrFail($assessmentId);

    if ($assessment->questions_count === 0) {
        return back()->withErrors(['publish' => 'Add at least one question before publishing.']);
    }

    $assessment->update(['status' => 'published']);

    return redirect()->route('assessments.builder', $assessment->id);
}

    public function unpublish(Request $request, int $assessmentId)
    {
        $org = $request->user()->currentOrganization();

        $assessment = Assessment::where('organization_id', $org->id)->findOrFail($assessmentId);

        $assessment->update(['status' => 'draft']);

        return redirect()->route('assessments.builder', $assessment->id);
    }

}
