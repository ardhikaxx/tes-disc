<?php

namespace Database\Seeders;

use App\Models\DiscPattern;
use Illuminate\Database\Seeder;

class DiscPatternSeeder extends Seeder
{
    /**
     * Seed the deterministic profile patterns used by DiscScoringService.
     *
     * Priority order matters: BALANCED is evaluated first, then two-dimension
     * COMBINATION patterns, then single-dimension fallbacks.
     */
    public function run(): void
    {
        $source = 'Aturan penentuan pola internal (deterministik berdasarkan urutan skor CHANGE); bukan tabel tipe universal.';

        $patterns = [
            ['code' => 'BALANCED', 'name' => 'Profil Seimbang', 'pattern_type' => 'BALANCED', 'primary_dimension' => null, 'secondary_dimension' => null, 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => 4.0, 'priority' => 1],
            ['code' => 'D-I', 'name' => 'Dominance-Influence', 'pattern_type' => 'COMBINATION', 'primary_dimension' => 'D', 'secondary_dimension' => 'I', 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 10],
            ['code' => 'D-S', 'name' => 'Dominance-Steadiness', 'pattern_type' => 'COMBINATION', 'primary_dimension' => 'D', 'secondary_dimension' => 'S', 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 10],
            ['code' => 'D-C', 'name' => 'Dominance-Conscientiousness', 'pattern_type' => 'COMBINATION', 'primary_dimension' => 'D', 'secondary_dimension' => 'C', 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 10],
            ['code' => 'I-S', 'name' => 'Influence-Steadiness', 'pattern_type' => 'COMBINATION', 'primary_dimension' => 'I', 'secondary_dimension' => 'S', 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 10],
            ['code' => 'I-C', 'name' => 'Influence-Conscientiousness', 'pattern_type' => 'COMBINATION', 'primary_dimension' => 'I', 'secondary_dimension' => 'C', 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 10],
            ['code' => 'S-C', 'name' => 'Steadiness-Conscientiousness', 'pattern_type' => 'COMBINATION', 'primary_dimension' => 'S', 'secondary_dimension' => 'C', 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 10],
            ['code' => 'D', 'name' => 'Profil Dominance', 'pattern_type' => 'SINGLE', 'primary_dimension' => 'D', 'secondary_dimension' => null, 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 20],
            ['code' => 'I', 'name' => 'Profil Influence', 'pattern_type' => 'SINGLE', 'primary_dimension' => 'I', 'secondary_dimension' => null, 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 20],
            ['code' => 'S', 'name' => 'Profil Steadiness', 'pattern_type' => 'SINGLE', 'primary_dimension' => 'S', 'secondary_dimension' => null, 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 20],
            ['code' => 'C', 'name' => 'Profil Conscientiousness', 'pattern_type' => 'SINGLE', 'primary_dimension' => 'C', 'secondary_dimension' => null, 'min_primary_score' => null, 'min_secondary_score' => null, 'max_gap' => null, 'priority' => 20],
        ];

        foreach ($patterns as $pattern) {
            DiscPattern::updateOrCreate(
                ['code' => $pattern['code'], 'disc_test_version_id' => null],
                array_merge($pattern, [
                    'source_reference' => $source,
                    'is_active' => true,
                ])
            );
        }
    }
}
