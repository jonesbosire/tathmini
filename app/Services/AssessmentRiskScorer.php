<?php

namespace App\Services;

use App\Models\AssessmentAttempt;

class AssessmentRiskScorer
{
    public function score(AssessmentAttempt $attempt): array
    {
        $counts = $attempt->events()
            ->selectRaw('type, count(*) as c')
            ->groupBy('type')
            ->pluck('c', 'type')
            ->toArray();

        $score = 0;

        $score += ($counts['visibility_hidden'] ?? 0) * 5;
        $score += ($counts['blur'] ?? 0) * 3;
        $score += ($counts['fullscreen_exit'] ?? 0) * 10;
        $score += ($counts['paste'] ?? 0) * 8;
        $score += ($counts['copy'] ?? 0) * 4;
        $score += ($counts['contextmenu'] ?? 0) * 2;

        $level = 'low';
        if ($score >= 30) $level = 'high';
        else if ($score >= 10) $level = 'medium';

        return compact('score', 'level', 'counts');
    }
}
