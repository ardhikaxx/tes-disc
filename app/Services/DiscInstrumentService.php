<?php

namespace App\Services;

use App\Enums\VersionStatus;
use App\Models\DiscConversionTable;
use App\Models\DiscInterpretation;
use App\Models\DiscItem;
use App\Models\DiscPattern;
use App\Models\DiscQuestionGroup;
use App\Models\DiscScoringRule;
use App\Models\DiscTest;
use App\Models\DiscTestVersion;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DiscInstrumentService
{
    public function cloneVersion(DiscTestVersion $source, string $newVersionNumber, ?string $notes = null): DiscTestVersion
    {
        $exists = DiscTestVersion::query()
            ->where('disc_test_id', $source->disc_test_id)
            ->where('version_number', $newVersionNumber)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'version_number' => "Nomor versi {$newVersionNumber} sudah ada pada instrumen ini.",
            ]);
        }

        return DB::transaction(function () use ($source, $newVersionNumber, $notes): DiscTestVersion {
            $cloned = DiscTestVersion::create([
                'disc_test_id' => $source->disc_test_id,
                'version_number' => $newVersionNumber,
                'algorithm_version' => $source->algorithm_version,
                'scoring_method' => $source->scoring_method,
                'expected_group_count' => $source->expected_group_count,
                'items_per_group' => $source->items_per_group,
                'has_official_norms' => $source->has_official_norms,
                'instrument_source' => $source->instrument_source,
                'notes' => $notes ?? "Kloning dari versi {$source->version_number}",
                'status' => VersionStatus::Draft,
                'published_at' => null,
            ]);

            $groups = $source->questionGroups()->with('items')->orderBy('sort_order')->get();
            foreach ($groups as $group) {
                $newGroup = DiscQuestionGroup::create([
                    'disc_test_version_id' => $cloned->id,
                    'group_number' => $group->group_number,
                    'prompt_text' => $group->prompt_text,
                    'is_active' => $group->is_active,
                    'sort_order' => $group->sort_order,
                ]);

                foreach ($group->items as $item) {
                    DiscItem::create([
                        'disc_question_group_id' => $newGroup->id,
                        'disc_dimension_id' => $item->disc_dimension_id,
                        'least_dimension_id' => $item->least_dimension_id,
                        'item_code' => $item->item_code,
                        'statement_text' => $item->statement_text,
                        'weight' => $item->weight,
                        'sort_order' => $item->sort_order,
                        'is_active' => $item->is_active,
                    ]);
                }
            }

            foreach ($source->scoringRules as $rule) {
                DiscScoringRule::create([
                    'disc_test_version_id' => $cloned->id,
                    'rule_key' => $rule->rule_key,
                    'rule_name' => $rule->rule_name,
                    'scoring_mode' => $rule->scoring_mode,
                    'compute_change' => $rule->compute_change,
                    'use_conversion_table' => $rule->use_conversion_table,
                    'most_weight' => $rule->most_weight,
                    'least_weight' => $rule->least_weight,
                    'tie_breaker_order' => $rule->tie_breaker_order,
                    'source_reference' => $rule->source_reference,
                    'config_json' => $rule->config_json,
                    'is_active' => $rule->is_active,
                ]);
            }

            foreach ($source->conversionTables as $row) {
                DiscConversionTable::create([
                    'disc_test_version_id' => $cloned->id,
                    'disc_dimension_id' => $row->disc_dimension_id,
                    'graph_type' => $row->graph_type,
                    'raw_score' => $row->raw_score,
                    'converted_score' => $row->converted_score,
                    'band_label' => $row->band_label,
                    'source_reference' => $row->source_reference,
                ]);
            }

            $patternIdMap = [];
            foreach ($source->patterns as $pattern) {
                $newPattern = DiscPattern::create([
                    'disc_test_version_id' => $cloned->id,
                    'code' => $pattern->code,
                    'name' => $pattern->name,
                    'pattern_type' => $pattern->pattern_type,
                    'primary_dimension' => $pattern->primary_dimension,
                    'secondary_dimension' => $pattern->secondary_dimension,
                    'min_primary_score' => $pattern->min_primary_score,
                    'min_secondary_score' => $pattern->min_secondary_score,
                    'max_gap' => $pattern->max_gap,
                    'priority' => $pattern->priority,
                    'source_reference' => $pattern->source_reference,
                    'is_active' => $pattern->is_active,
                ]);
                $patternIdMap[$pattern->id] = $newPattern->id;
            }

            foreach ($source->interpretations as $interp) {
                DiscInterpretation::create([
                    'disc_test_version_id' => $cloned->id,
                    'disc_dimension_id' => $interp->disc_dimension_id,
                    'disc_pattern_id' => $interp->disc_pattern_id ? ($patternIdMap[$interp->disc_pattern_id] ?? $interp->disc_pattern_id) : null,
                    'interpretation_type' => $interp->interpretation_type,
                    'score_band' => $interp->score_band,
                    'min_score' => $interp->min_score,
                    'max_score' => $interp->max_score,
                    'title' => $interp->title,
                    'summary' => $interp->summary,
                    'decision_making' => $interp->decision_making,
                    'communication_style' => $interp->communication_style,
                    'work_environment' => $interp->work_environment,
                    'strengths' => $interp->strengths,
                    'challenges' => $interp->challenges,
                    'development_advice' => $interp->development_advice,
                    'source_reference' => $interp->source_reference,
                    'is_active' => $interp->is_active,
                ]);
            }

            return $cloned;
        });
    }

    public function publishVersion(DiscTestVersion $version): void
    {
        $groups = $version->questionGroups()
            ->where('is_active', true)
            ->with(['items' => fn ($q) => $q->where('is_active', true)])
            ->get();

        if ($groups->isEmpty()) {
            throw ValidationException::withMessages([
                'version' => 'Versi tes belum memiliki kelompok pertanyaan aktif untuk dipublikasikan.',
            ]);
        }

        foreach ($groups as $group) {
            if ($group->items->count() < max(2, (int) $version->items_per_group)) {
                throw ValidationException::withMessages([
                    'version' => "Kelompok {$group->group_number} harus memiliki minimal {$version->items_per_group} pernyataan aktif.",
                ]);
            }
        }

        DB::transaction(function () use ($version): void {
            DiscTestVersion::query()
                ->where('disc_test_id', $version->disc_test_id)
                ->where('id', '!=', $version->id)
                ->where('status', VersionStatus::Published->value)
                ->update(['status' => VersionStatus::Archived->value]);

            $version->update([
                'status' => VersionStatus::Published,
                'published_at' => now(),
            ]);

            $version->test()->update([
                'current_version_id' => $version->id,
            ]);
        });
    }

    public function setPublicDefaultTest(DiscTest $test): void
    {
        DB::transaction(function () use ($test): void {
            DiscTest::query()->where('id', '!=', $test->id)->update(['is_public_default' => false]);
            $test->update(['is_public_default' => true]);
        });
    }
}
