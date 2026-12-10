<?php

use App\Enums\AttemptStatus;
use App\Models\DiscAnswer;
use App\Models\DiscAttempt;
use App\Models\DiscTest;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\DiscDimensionSeeder;
use Database\Seeders\DiscInstrumentSeeder;
use Database\Seeders\DiscInterpretationSeeder;
use Database\Seeders\DiscPatternSeeder;
use Illuminate\Support\Str;

/**
 * Seed the development instrument data used by most feature tests.
 */
function seedDiscDevelopmentData(): void
{
    (new AppSettingSeeder)->run();
    (new DiscDimensionSeeder)->run();
    (new DiscPatternSeeder)->run();
    (new DiscInstrumentSeeder)->run();
    (new DiscInterpretationSeeder)->run();
}

/**
 * Create an IN_PROGRESS attempt bound to the published development version.
 */
function createAttempt(?string $name = 'Peserta Uji'): DiscAttempt
{
    $test = DiscTest::query()->where('slug', 'disc-insight-forced-choice')->firstOrFail();
    $version = $test->resolveActiveVersion();

    return DiscAttempt::create([
        'attempt_token' => Str::random(48),
        'disc_test_id' => $test->id,
        'disc_test_version_id' => $version->id,
        'participant_name' => $name,
        'participant_email' => null,
        'status' => AttemptStatus::InProgress,
        'current_group_number' => 1,
        'instrument_version_snapshot' => $version->version_number,
        'algorithm_version_snapshot' => $version->algorithm_version,
        'started_at' => now(),
    ]);
}

/**
 * Bind an attempt token to the current test session so that subsequent
 * requests are authorized as the participant who started the attempt.
 */
function withAttemptSession(DiscAttempt $attempt): void
{
    test()->withSession(['disc_attempt_tokens' => [$attempt->attempt_token]]);
}

/**
 * Answer every group of the attempt.
 *
 * @param  array<int, string>  $mostCodes  dimension code picked as MOST per group
 * @param  array<int, string>  $leastCodes  dimension code picked as LEAST per group
 */
function fillAnswers(DiscAttempt $attempt, array $mostCodes, array $leastCodes): void
{
    $groups = $attempt->version()->firstOrFail()
        ->questionGroups()
        ->with(['items' => fn ($query) => $query->with('dimension')->orderBy('sort_order')])
        ->get()
        ->values();

    foreach ($groups as $index => $group) {
        $itemsByCode = $group->items->keyBy(fn ($item) => $item->dimension?->code);

        $mostItem = $itemsByCode->get($mostCodes[$index] ?? $mostCodes[0]);
        $leastItem = $itemsByCode->get($leastCodes[$index] ?? $leastCodes[0]);

        DiscAnswer::create([
            'disc_attempt_id' => $attempt->id,
            'disc_question_group_id' => $group->id,
            'most_item_id' => $mostItem->id,
            'least_item_id' => $leastItem->id,
            'answered_at' => now(),
        ]);
    }
}

/**
 * Answer all groups with the same pattern: every group picks $most as MOST
 * and $least as LEAST.
 */
function fillUniformAnswers(DiscAttempt $attempt, string $mostCode, string $leastCode): void
{
    $total = $attempt->version()->firstOrFail()->questionGroups()->count();

    fillAnswers(
        $attempt,
        array_fill(0, $total, $mostCode),
        array_fill(0, $total, $leastCode)
    );
}
