<?php

namespace App\Services;

use App\Models\DiscAnswer;
use App\Models\DiscAttempt;
use App\Models\DiscConversionTable;
use App\Models\DiscDimension;
use App\Models\DiscInterpretation;
use App\Models\DiscPattern;
use App\Models\DiscQuestionGroup;
use App\Models\DiscResult;
use App\Models\DiscScoringRule;
use App\Models\DiscTestVersion;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class DiscScoringService
{
    /** @var array<int, string> */
    private const DEFAULT_DIMENSIONS = ['D', 'I', 'S', 'C'];

    public function scoreAndPersist(DiscAttempt $attempt): DiscResult
    {
        $version = $attempt->version()->firstOrFail();

        $groups = $this->loadActiveGroups($version);
        $answersByGroup = $this->loadAndValidateAnswers($attempt, $groups);
        $rule = $this->resolveScoringRule($version);

        $rawMost = $this->computeMostScores($groups, $answersByGroup, $rule);
        $rawLeast = $this->computeLeastScores($groups, $answersByGroup, $rule);
        $rawChange = $rule->compute_change
            ? $this->computeChangeScores($rawMost, $rawLeast)
            : $this->emptyDimensionMap();

        $convertedScores = $this->applyConversionTable($version, $rule, $rawMost, $rawLeast, $rawChange);

        $rankingBasis = $this->resolveRankingBasis($rule, $rawMost, $rawChange, $convertedScores);
        $tieBreaker = $this->resolveTieBreaker($rule);
        $rankedDimensions = $this->rankDimensions($rankingBasis, $tieBreaker);

        $matchedPattern = $this->determinePattern($version, $rankedDimensions);
        $primaryDimension = $rankedDimensions[0]['code'] ?? null;
        $secondaryDimension = $rankedDimensions[1]['code'] ?? null;
        $dominantProfile = $matchedPattern?->code ?? $primaryDimension;

        $interpretationSnapshot = $this->buildInterpretationSnapshot(
            $version,
            $rankingBasis,
            $matchedPattern
        );

        $breakdown = [
            'rule_key' => $rule->rule_key,
            'rule_name' => $rule->rule_name,
            'scoring_mode' => $rule->scoring_mode,
            'compute_change' => $rule->compute_change,
            'use_conversion_table' => $rule->use_conversion_table,
            'most_weight' => (float) $rule->most_weight,
            'least_weight' => (float) $rule->least_weight,
            'tie_breaker_order' => $tieBreaker,
            'source_reference' => $rule->source_reference,
            'ranked_dimensions' => $rankedDimensions,
            'total_groups_scored' => $groups->count(),
            'group_audit' => $this->buildGroupAudit($groups, $answersByGroup),
        ];

        return DiscResult::updateOrCreate(
            ['disc_attempt_id' => $attempt->id],
            [
                'disc_test_version_id' => $version->id,
                'disc_pattern_id' => $matchedPattern?->id,
                'instrument_version' => $version->version_number,
                'algorithm_version' => $version->algorithm_version,
                'has_official_norms' => (bool) ($version->has_official_norms && $convertedScores !== null),
                'raw_most_scores' => $rawMost,
                'raw_least_scores' => $rawLeast,
                'raw_change_scores' => $rawChange,
                'converted_scores' => $convertedScores,
                'dominant_profile' => $dominantProfile,
                'primary_dimension' => $primaryDimension,
                'secondary_dimension' => $secondaryDimension,
                'interpretation_snapshot' => $interpretationSnapshot,
                'scoring_breakdown' => $breakdown,
                'computed_at' => now(),
            ]
        );
    }

    /**
     * @return Collection<int, DiscQuestionGroup>
     */
    private function loadActiveGroups(DiscTestVersion $version): Collection
    {
        $groups = $version->questionGroups()
            ->where('is_active', true)
            ->with(['items' => function ($query): void {
                $query->where('is_active', true)
                    ->with(['dimension', 'leastDimension'])
                    ->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->orderBy('group_number')
            ->get();

        if ($groups->isEmpty()) {
            throw ValidationException::withMessages([
                'answers' => 'Versi instrumen tes belum memiliki kelompok pertanyaan aktif.',
            ]);
        }

        return $groups;
    }

    /**
     * @param  Collection<int, DiscQuestionGroup>  $groups
     * @return Collection<int, DiscAnswer>
     */
    private function loadAndValidateAnswers(DiscAttempt $attempt, Collection $groups): Collection
    {
        $answersByGroup = $attempt->answers()
            ->with(['mostItem.dimension', 'leastItem.dimension', 'leastItem.leastDimension'])
            ->get()
            ->keyBy('disc_question_group_id');

        $missingGroups = [];

        foreach ($groups as $group) {
            /** @var DiscAnswer|null $answer */
            $answer = $answersByGroup->get($group->id);

            if (! $answer) {
                $missingGroups[] = $group->group_number;

                continue;
            }

            if ($answer->most_item_id === $answer->least_item_id) {
                throw ValidationException::withMessages([
                    'answers' => "Kelompok {$group->group_number} memiliki pilihan MOST dan LEAST yang sama.",
                ]);
            }

            $activeItemIds = $group->items->pluck('id')->all();

            if (! in_array($answer->most_item_id, $activeItemIds, true) || ! in_array($answer->least_item_id, $activeItemIds, true)) {
                throw ValidationException::withMessages([
                    'answers' => "Jawaban pada kelompok {$group->group_number} tidak sesuai dengan item aktif instrumen.",
                ]);
            }
        }

        if ($missingGroups !== []) {
            $missingList = implode(', ', $missingGroups);

            throw ValidationException::withMessages([
                'answers' => "Masih terdapat kelompok pertanyaan yang belum dijawab: {$missingList}.",
            ]);
        }

        return $answersByGroup;
    }

    private function resolveScoringRule(DiscTestVersion $version): DiscScoringRule
    {
        $rule = $version->scoringRules()
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if ($rule) {
            return $rule;
        }

        return new DiscScoringRule([
            'disc_test_version_id' => $version->id,
            'rule_key' => 'default_most_least_change',
            'rule_name' => 'Default Forced-Choice MOST/LEAST/CHANGE Tally',
            'scoring_mode' => 'most_least_change',
            'compute_change' => true,
            'use_conversion_table' => false,
            'most_weight' => 1.0,
            'least_weight' => 1.0,
            'tie_breaker_order' => self::DEFAULT_DIMENSIONS,
            'source_reference' => 'Skor mentah internal berbasis selisih pilihan MOST dan LEAST (tanpa tabel norma komersial).',
            'is_active' => true,
        ]);
    }

    /**
     * @param  Collection<int, DiscQuestionGroup>  $groups
     * @param  Collection<int, DiscAnswer>  $answersByGroup
     * @return array<string, float>
     */
    private function computeMostScores(Collection $groups, Collection $answersByGroup, DiscScoringRule $rule): array
    {
        $scores = $this->emptyDimensionMap();
        $mostWeight = (float) $rule->most_weight;

        foreach ($groups as $group) {
            /** @var DiscAnswer $answer */
            $answer = $answersByGroup->get($group->id);
            $item = $group->items->firstWhere('id', $answer->most_item_id);
            $dimensionCode = $item?->dimension?->code;

            if ($dimensionCode !== null && array_key_exists($dimensionCode, $scores)) {
                $scores[$dimensionCode] = round($scores[$dimensionCode] + ((float) $item->weight * $mostWeight), 2);
            }
        }

        return $scores;
    }

    /**
     * @param  Collection<int, DiscQuestionGroup>  $groups
     * @param  Collection<int, DiscAnswer>  $answersByGroup
     * @return array<string, float>
     */
    private function computeLeastScores(Collection $groups, Collection $answersByGroup, DiscScoringRule $rule): array
    {
        $scores = $this->emptyDimensionMap();
        $leastWeight = (float) $rule->least_weight;

        foreach ($groups as $group) {
            /** @var DiscAnswer $answer */
            $answer = $answersByGroup->get($group->id);
            $item = $group->items->firstWhere('id', $answer->least_item_id);
            $dimensionCode = $item?->leastDimension?->code ?? $item?->dimension?->code;

            if ($dimensionCode !== null && array_key_exists($dimensionCode, $scores)) {
                $scores[$dimensionCode] = round($scores[$dimensionCode] + ((float) $item->weight * $leastWeight), 2);
            }
        }

        return $scores;
    }

    /**
     * @param  array<string, float>  $rawMost
     * @param  array<string, float>  $rawLeast
     * @return array<string, float>
     */
    private function computeChangeScores(array $rawMost, array $rawLeast): array
    {
        $change = [];

        foreach (self::DEFAULT_DIMENSIONS as $code) {
            $change[$code] = round(($rawMost[$code] ?? 0.0) - ($rawLeast[$code] ?? 0.0), 2);
        }

        return $change;
    }

    /**
     * @param  array<string, float>  $rawMost
     * @param  array<string, float>  $rawLeast
     * @param  array<string, float>  $rawChange
     * @return array<string, array<string, float|string|null>>|null
     */
    private function applyConversionTable(
        DiscTestVersion $version,
        DiscScoringRule $rule,
        array $rawMost,
        array $rawLeast,
        array $rawChange
    ): ?array {
        if (! $version->has_official_norms || ! $rule->use_conversion_table) {
            return null;
        }

        $entries = DiscConversionTable::query()
            ->where('disc_test_version_id', $version->id)
            ->with('dimension')
            ->get();

        if ($entries->isEmpty()) {
            return null;
        }

        $lookup = [];
        foreach ($entries as $entry) {
            $code = $entry->dimension?->code;
            if ($code) {
                $lookup[$entry->graph_type][$code][(int) $entry->raw_score] = [
                    'converted' => (float) $entry->converted_score,
                    'band_label' => $entry->band_label,
                    'source_reference' => $entry->source_reference,
                ];
            }
        }

        $graphs = [
            'MOST' => $rawMost,
            'LEAST' => $rawLeast,
        ];

        if ($rule->compute_change) {
            $graphs['CHANGE'] = $rawChange;
        }

        $result = [];

        foreach ($graphs as $graphType => $rawScores) {
            if (! isset($lookup[$graphType])) {
                continue;
            }

            foreach (self::DEFAULT_DIMENSIONS as $code) {
                $rawInt = (int) round($rawScores[$code] ?? 0);
                if (isset($lookup[$graphType][$code][$rawInt])) {
                    $result[$graphType][$code] = $lookup[$graphType][$code][$rawInt]['converted'];
                }
            }
        }

        return $result === [] ? null : $result;
    }

    /**
     * @param  array<string, float>  $rawMost
     * @param  array<string, float>  $rawChange
     * @param  array<string, array<string, float|string|null>>|null  $convertedScores
     * @return array<string, float>
     */
    private function resolveRankingBasis(
        DiscScoringRule $rule,
        array $rawMost,
        array $rawChange,
        ?array $convertedScores
    ): array {
        if ($rule->compute_change && isset($convertedScores['CHANGE']) && count($convertedScores['CHANGE']) === 4) {
            return array_map(static fn (mixed $v): float => (float) $v, $convertedScores['CHANGE']);
        }

        if (! $rule->compute_change && isset($convertedScores['MOST']) && count($convertedScores['MOST']) === 4) {
            return array_map(static fn (mixed $v): float => (float) $v, $convertedScores['MOST']);
        }

        return $rule->compute_change ? $rawChange : $rawMost;
    }

    /**
     * @return array<int, string>
     */
    private function resolveTieBreaker(DiscScoringRule $rule): array
    {
        $order = $rule->tie_breaker_order;

        if (! is_array($order) || count($order) < 4) {
            return self::DEFAULT_DIMENSIONS;
        }

        return array_values($order);
    }

    /**
     * @param  array<string, float>  $scores
     * @param  array<int, string>  $tieBreaker
     * @return array<int, array{code: string, score: float, rank: int}>
     */
    private function rankDimensions(array $scores, array $tieBreaker): array
    {
        $items = [];

        foreach (self::DEFAULT_DIMENSIONS as $code) {
            $items[] = [
                'code' => $code,
                'score' => (float) ($scores[$code] ?? 0.0),
            ];
        }

        usort($items, function (array $a, array $b) use ($tieBreaker): int {
            $cmp = $b['score'] <=> $a['score'];

            if ($cmp !== 0) {
                return $cmp;
            }

            $indexA = array_search($a['code'], $tieBreaker, true);
            $indexB = array_search($b['code'], $tieBreaker, true);

            return ($indexA === false ? 99 : $indexA) <=> ($indexB === false ? 99 : $indexB);
        });

        return array_values(array_map(
            static fn (array $item, int $idx): array => [
                'code' => $item['code'],
                'score' => $item['score'],
                'rank' => $idx + 1,
            ],
            $items,
            array_keys($items)
        ));
    }

    /**
     * @param  array<int, array{code: string, score: float, rank: int}>  $rankedDimensions
     */
    private function determinePattern(DiscTestVersion $version, array $rankedDimensions): ?DiscPattern
    {
        $patterns = DiscPattern::query()
            ->where('is_active', true)
            ->where(function ($query) use ($version): void {
                $query->where('disc_test_version_id', $version->id)
                    ->orWhereNull('disc_test_version_id');
            })
            ->orderByRaw('CASE WHEN disc_test_version_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('priority')
            ->orderBy('id')
            ->get();

        if ($patterns->isEmpty() || count($rankedDimensions) < 4) {
            return null;
        }

        $primary = $rankedDimensions[0];
        $secondary = $rankedDimensions[1];
        $lowest = $rankedDimensions[3];

        $gap = round($primary['score'] - $secondary['score'], 2);
        $spread = round($primary['score'] - $lowest['score'], 2);

        foreach ($patterns as $pattern) {
            if ($pattern->pattern_type === 'BALANCED') {
                $maxSpread = $pattern->max_gap ?? 2.0;

                if ($spread <= $maxSpread) {
                    return $pattern;
                }

                continue;
            }

            if ($pattern->pattern_type === 'COMBINATION') {
                if (
                    $pattern->primary_dimension === $primary['code']
                    && $pattern->secondary_dimension === $secondary['code']
                    && ($pattern->min_primary_score === null || $primary['score'] >= $pattern->min_primary_score)
                    && ($pattern->min_secondary_score === null || $secondary['score'] >= $pattern->min_secondary_score)
                    && ($pattern->max_gap === null || $gap <= $pattern->max_gap)
                ) {
                    return $pattern;
                }

                continue;
            }

            if ($pattern->pattern_type === 'SINGLE') {
                if (
                    $pattern->primary_dimension === $primary['code']
                    && ($pattern->min_primary_score === null || $primary['score'] >= $pattern->min_primary_score)
                ) {
                    return $pattern;
                }
            }
        }

        return $patterns->firstWhere('code', $primary['code']);
    }

    /**
     * @param  array<string, float>  $rankingBasis
     * @return array<string, mixed>
     */
    private function buildInterpretationSnapshot(
        DiscTestVersion $version,
        array $rankingBasis,
        ?DiscPattern $matchedPattern
    ): array {
        $dimensions = DiscDimension::query()->orderBy('sort_order')->get()->keyBy('code');

        $dimensionInterpretations = [];

        foreach ($dimensions as $code => $dimension) {
            $score = $rankingBasis[$code] ?? 0.0;

            $interpretation = DiscInterpretation::query()
                ->where('is_active', true)
                ->where('interpretation_type', 'DIMENSION')
                ->where('disc_dimension_id', $dimension->id)
                ->where(function ($query) use ($version): void {
                    $query->where('disc_test_version_id', $version->id)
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

            if ($interpretation) {
                $dimensionInterpretations[$code] = [
                    'title' => $interpretation->title,
                    'score_band' => $interpretation->score_band,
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

        $patternSnapshot = null;

        if ($matchedPattern) {
            $patternInterp = DiscInterpretation::query()
                ->where('is_active', true)
                ->where('interpretation_type', 'PATTERN')
                ->where('disc_pattern_id', $matchedPattern->id)
                ->where(function ($query) use ($version): void {
                    $query->where('disc_test_version_id', $version->id)
                        ->orWhereNull('disc_test_version_id');
                })
                ->orderByRaw('CASE WHEN disc_test_version_id IS NULL THEN 1 ELSE 0 END')
                ->first();

            if ($patternInterp) {
                $patternSnapshot = [
                    'code' => $matchedPattern->code,
                    'name' => $matchedPattern->name,
                    'pattern_type' => $matchedPattern->pattern_type,
                    'title' => $patternInterp->title,
                    'summary' => $patternInterp->summary,
                    'decision_making' => $patternInterp->decision_making,
                    'communication_style' => $patternInterp->communication_style,
                    'work_environment' => $patternInterp->work_environment,
                    'strengths' => $patternInterp->strengths ?? [],
                    'challenges' => $patternInterp->challenges ?? [],
                    'development_advice' => $patternInterp->development_advice ?? [],
                    'source_reference' => $patternInterp->source_reference,
                ];
            }
        }

        return [
            'dimensions' => $dimensionInterpretations,
            'pattern' => $patternSnapshot,
        ];
    }

    /**
     * @param  Collection<int, DiscQuestionGroup>  $groups
     * @param  Collection<int, DiscAnswer>  $answersByGroup
     * @return array<int, array<string, mixed>>
     */
    private function buildGroupAudit(Collection $groups, Collection $answersByGroup): array
    {
        $audit = [];

        foreach ($groups as $group) {
            /** @var DiscAnswer $answer */
            $answer = $answersByGroup->get($group->id);
            $mostItem = $group->items->firstWhere('id', $answer->most_item_id);
            $leastItem = $group->items->firstWhere('id', $answer->least_item_id);

            $audit[] = [
                'group_number' => $group->group_number,
                'most_item_id' => $mostItem?->id,
                'most_dimension' => $mostItem?->dimension?->code,
                'least_item_id' => $leastItem?->id,
                'least_dimension' => $leastItem?->leastDimension?->code ?? $leastItem?->dimension?->code,
            ];
        }

        return $audit;
    }

    /**
     * @return array<string, float>
     */
    private function emptyDimensionMap(): array
    {
        return [
            'D' => 0.0,
            'I' => 0.0,
            'S' => 0.0,
            'C' => 0.0,
        ];
    }
}
