<?php

namespace App\Http\Controllers\Assessments;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentQuestion;
use Illuminate\Http\Request;

class AssessmentQuestionController extends Controller
{
    public function store(Request $request, int $assessmentId)
    {
        $org = $request->user()->currentOrganization();

        $assessment = Assessment::where('organization_id', $org->id)->findOrFail($assessmentId);

                $data = $request->validate([
            'type' => ['required', 'in:mcq,likert,numeric'],
            'prompt' => ['required', 'string', 'min:3', 'max:5000'],
            'required' => ['nullable', 'boolean'],

            // MCQ (only required for mcq)
            'options' => ['required_if:type,mcq', 'array', 'min:2'],
            'options.*.label' => ['required_if:type,mcq', 'string', 'min:1', 'max:255'],

            // Likert
            'likert_min_label' => ['nullable', 'string', 'max:80'],
            'likert_max_label' => ['nullable', 'string', 'max:80'],
            'likert_steps' => ['nullable', 'integer', 'min:3', 'max:10'],

            // Numeric
            'numeric_min' => ['nullable', 'numeric'],
            'numeric_max' => ['nullable', 'numeric'],
        ]);

        $nextOrder = (int) AssessmentQuestion::where('assessment_id', $assessment->id)->max('order');
        $nextOrder = $nextOrder ? $nextOrder + 1 : 1;

        $meta = [];

        if ($data['type'] === 'likert') {
            $meta = [
                'min_label' => $data['likert_min_label'] ?? 'Strongly disagree',
                'max_label' => $data['likert_max_label'] ?? 'Strongly agree',
                'steps' => $data['likert_steps'] ?? 5,
            ];
        }

        if ($data['type'] === 'numeric') {
            $meta = [
                'min' => $data['numeric_min'] ?? null,
                'max' => $data['numeric_max'] ?? null,
            ];
        }

        $question = AssessmentQuestion::create([
            'assessment_id' => $assessment->id,
            'type' => $data['type'],
            'prompt' => $data['prompt'],
            'required' => $data['required'] ?? true,
            'order' => $nextOrder,
            'meta' => $meta,
        ]);

        if ($data['type'] === 'mcq') {
            $options = $data['options'] ?? [];

            // Ensure at least 2 options for MCQ
            if (count($options) < 2) {
                $question->delete();
                return back()->withErrors(['options' => 'MCQ requires at least 2 options.']);
            }

            foreach (array_values($options) as $i => $opt) {
                $question->options()->create([
                    'label' => $opt['label'],
                    'order' => $i + 1,
                ]);
            }
        }

        return redirect()->route('assessments.builder', $assessment->id);
    }

    public function update(Request $request, int $assessmentId, int $questionId)
{
    $org = $request->user()->currentOrganization();

    $assessment = Assessment::where('organization_id', $org->id)->findOrFail($assessmentId);

    $question = $assessment->questions()->with('options')->findOrFail($questionId);

    $data = $request->validate([
        'prompt' => ['required', 'string', 'min:3', 'max:5000'],
        'required' => ['nullable', 'boolean'],

        // MCQ options (only when question is mcq)
        'options' => ['nullable', 'array'],
        'options.*.id' => ['nullable', 'integer'],
        'options.*.label' => ['required_with:options', 'string', 'min:1', 'max:255'],

        // Likert fields
        'likert_min_label' => ['nullable', 'string', 'max:80'],
        'likert_max_label' => ['nullable', 'string', 'max:80'],
        'likert_steps' => ['nullable', 'integer', 'min:3', 'max:10'],

        // Numeric fields
        'numeric_min' => ['nullable', 'numeric'],
        'numeric_max' => ['nullable', 'numeric'],
    ]);

    $question->update([
        'prompt' => $data['prompt'],
        'required' => $data['required'] ?? true,
    ]);

    // Update meta by type
    if ($question->type === 'likert') {
        $question->update([
            'meta' => [
                'min_label' => $data['likert_min_label'] ?? ($question->meta['min_label'] ?? 'Strongly disagree'),
                'max_label' => $data['likert_max_label'] ?? ($question->meta['max_label'] ?? 'Strongly agree'),
                'steps' => $data['likert_steps'] ?? ($question->meta['steps'] ?? 5),
            ],
        ]);
    }

    if ($question->type === 'numeric') {
        $question->update([
            'meta' => [
                'min' => $data['numeric_min'] ?? ($question->meta['min'] ?? null),
                'max' => $data['numeric_max'] ?? ($question->meta['max'] ?? null),
            ],
        ]);
    }

    // MCQ: Replace options (simple and safe for now)
    if ($question->type === 'mcq' && array_key_exists('options', $data)) {
        $question->options()->delete();

        foreach (array_values($data['options']) as $i => $opt) {
            $question->options()->create([
                'label' => $opt['label'],
                'order' => $i + 1,
            ]);
        }
    }

    return redirect()->route('assessments.builder', $assessment->id);
}

    public function destroy(Request $request, int $assessmentId, int $questionId)
    {
        $org = $request->user()->currentOrganization();

        $assessment = Assessment::where('organization_id', $org->id)->findOrFail($assessmentId);

        $question = $assessment->questions()->findOrFail($questionId);

        $question->delete();

        // Re-pack order numbers neatly after deletion
        $questions = $assessment->questions()->orderBy('order')->get();
        foreach ($questions as $idx => $q) {
            $q->update(['order' => $idx + 1]);
        }

        return redirect()->route('assessments.builder', $assessment->id);
    }

    public function move(Request $request, int $assessmentId, int $questionId)
    {
        $org = $request->user()->currentOrganization();

        $assessment = Assessment::where('organization_id', $org->id)->findOrFail($assessmentId);

        $question = $assessment->questions()->findOrFail($questionId);

        $data = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        $direction = $data['direction'];

        $currentOrder = (int) $question->order;

        $swapWith = $assessment->questions()
            ->where('order', $direction === 'up' ? $currentOrder - 1 : $currentOrder + 1)
            ->first();

        if (!$swapWith) {
            return redirect()->route('assessments.builder', $assessment->id);
        }

        // swap orders
        $question->update(['order' => $swapWith->order]);
        $swapWith->update(['order' => $currentOrder]);

        return redirect()->route('assessments.builder', $assessment->id);
    }

}
