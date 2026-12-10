<?php

namespace App\Services;

use App\Models\DiscAttempt;
use App\Models\DiscDimension;
use App\Models\DiscInterpretation;
use App\Models\DiscPattern;
use App\Models\DiscResult;
use Illuminate\Support\Collection;

class DiscResultService
{
    /**
     * @return array<string, mixed>
     */
    public function buildResultViewData(DiscAttempt $attempt): array
    {
        $attempt->loadMissing(['test', 'version', 'result.pattern']);

        /** @var DiscResult $result */
        $result = $attempt->result;
        $dimensions = DiscDimension::query()->orderBy('sort_order')->get();

        $rawMost = $result->raw_most_scores ?? ['D' => 0, 'I' => 0, 'S' => 0, 'C' => 0];
        $rawLeast = $result->raw_least_scores ?? ['D' => 0, 'I' => 0, 'S' => 0, 'C' => 0];
        $rawChange = $result->raw_change_scores ?? ['D' => 0, 'I' => 0, 'S' => 0, 'C' => 0];
        $converted = $result->converted_scores;

        $rankingBasis = $this->resolveDisplayBasis($result, $rawMost, $rawChange, $converted);
        $dimensionDetails = $this->resolveDimensionDetails($attempt, $dimensions, $rankingBasis, $result);
        $patternDetail = $this->resolvePatternDetail($attempt, $result);

        $labels = $dimensions->map(fn (DiscDimension $d): string => "{$d->code} ({$d->name})")->values()->all();
        $colors = $dimensions->pluck('color_hex')->values()->all();
        $codes = $dimensions->pluck('code')->values()->all();

        $chartData = [
            'labels' => $labels,
            'codes' => $codes,
            'colors' => $colors,
            'most' => array_map(fn (string $c): float => (float) ($rawMost[$c] ?? 0), $codes),
            'least' => array_map(fn (string $c): float => (float) ($rawLeast[$c] ?? 0), $codes),
            'change' => array_map(fn (string $c): float => (float) ($rawChange[$c] ?? 0), $codes),
            'radar' => array_map(fn (string $c): float => (float) ($rankingBasis[$c] ?? 0), $codes),
            'has_converted' => $result->has_official_norms && is_array($converted),
            'converted' => $converted,
        ];

        return [
            'attempt' => $attempt,
            'result' => $result,
            'dimensions' => $dimensions,
            'dimensionDetails' => $dimensionDetails,
            'patternDetail' => $patternDetail,
            'chartData' => $chartData,
            'rawMost' => $rawMost,
            'rawLeast' => $rawLeast,
            'rawChange' => $rawChange,
            'convertedScores' => $converted,
        ];
    }

    /**
     * @param  array<string, float|int>  $rawMost
     * @param  array<string, float|int>  $rawChange
     * @param  array<string, mixed>|null  $converted
     * @return array<string, float>
     */
    private function resolveDisplayBasis(DiscResult $result, array $rawMost, array $rawChange, ?array $converted): array
    {
        if ($result->has_official_norms && isset($converted['CHANGE']) && is_array($converted['CHANGE'])) {
            return array_map(static fn (mixed $v): float => (float) $v, $converted['CHANGE']);
        }

        if ($rawChange !== [] && array_sum(array_map('abs', $rawChange)) > 0) {
            return array_map(static fn (mixed $v): float => (float) $v, $rawChange);
        }

        return array_map(static fn (mixed $v): float => (float) $v, $rawMost);
    }

    /**
     * @param  Collection<int, DiscDimension>  $dimensions
     * @param  array<string, float>  $rankingBasis
     * @return array<string, array<string, mixed>>
     */
    private function resolveDimensionDetails(
        DiscAttempt $attempt,
        $dimensions,
        array $rankingBasis,
        DiscResult $result
    ): array {
        $snapshotDimensions = $result->interpretation_snapshot['dimensions'] ?? [];
        $details = [];

        foreach ($dimensions as $dimension) {
            $score = $rankingBasis[$dimension->code] ?? 0.0;

            $liveInterpretation = DiscInterpretation::query()
                ->where('is_active', true)
                ->where('interpretation_type', 'DIMENSION')
                ->where('disc_dimension_id', $dimension->id)
                ->where(function ($query) use ($attempt): void {
                    $query->where('disc_test_version_id', $attempt->disc_test_version_id)
                        ->orWhereNull('disc_test_version_id');
                })
                ->where(function ($query) use ($score): void {
                    $query->where(function ($q) use ($score): void {
                        $q->whereNotNull('min_score')
                            ->whereNotNull('max_score')
                            ->where('min_score', '<=', $score)
                            ->where('max_score', '>=', $score);
                    })->orWhere(function ($q): void {
                        $q->whereNull('min_score')->whereNull('max_score');
                    });
                })
                ->orderByRaw('CASE WHEN disc_test_version_id IS NULL THEN 1 ELSE 0 END')
                ->orderByRaw('CASE WHEN min_score IS NOT NULL THEN 0 ELSE 1 END')
                ->first();

            $snap = $snapshotDimensions[$dimension->code] ?? [];

            $details[$dimension->code] = [
                'dimension' => $dimension,
                'title' => $liveInterpretation?->title ?? ($snap['title'] ?? $dimension->name),
                'score_band' => $liveInterpretation?->score_band ?? ($snap['score_band'] ?? null),
                'summary' => $liveInterpretation?->summary ?? ($snap['summary'] ?? $dimension->description),
                'decision_making' => $liveInterpretation?->decision_making ?? ($snap['decision_making'] ?? null),
                'communication_style' => $liveInterpretation?->communication_style ?? ($snap['communication_style'] ?? null),
                'work_environment' => $liveInterpretation?->work_environment ?? ($snap['work_environment'] ?? null),
                'strengths' => $liveInterpretation?->strengths ?? ($snap['strengths'] ?? []),
                'challenges' => $liveInterpretation?->challenges ?? ($snap['challenges'] ?? []),
                'development_advice' => $liveInterpretation?->development_advice ?? ($snap['development_advice'] ?? []),
                'source_reference' => $liveInterpretation?->source_reference ?? ($snap['source_reference'] ?? null),
            ];
        }

        return $details;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function resolvePatternDetail(DiscAttempt $attempt, DiscResult $result): ?array
    {
        $pattern = $result->pattern;
        $snapPattern = $result->interpretation_snapshot['pattern'] ?? null;

        if (! $pattern && $result->dominant_profile) {
            $pattern = DiscPattern::query()
                ->where('code', $result->dominant_profile)
                ->where('is_active', true)
                ->first();
        }

        if (! $pattern) {
            return $snapPattern;
        }

        $interpretation = DiscInterpretation::query()
            ->where('is_active', true)
            ->where('interpretation_type', 'PATTERN')
            ->where('disc_pattern_id', $pattern->id)
            ->where(function ($query) use ($attempt): void {
                $query->where('disc_test_version_id', $attempt->disc_test_version_id)
                    ->orWhereNull('disc_test_version_id');
            })
            ->orderByRaw('CASE WHEN disc_test_version_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if (! $interpretation) {
            return $snapPattern;
        }

        return [
            'code' => $pattern->code,
            'name' => $pattern->name,
            'pattern_type' => $pattern->pattern_type,
            'title' => $interpretation->title,
            'summary' => $interpretation->summary,
            'decision_making' => $interpretation->decision_making,
            'communication_style' => $interpretation->communication_style,
            'work_environment' => $interpretation->work_environment,
            'strengths' => $interpretation->strengths ?? [],
            'challenges' => $interpretation->challenges ?? [],
            'development_advice' => $interpretation->development_advice ?? [],
            'source_reference' => $interpretation->source_reference,
        ];
    }
}
