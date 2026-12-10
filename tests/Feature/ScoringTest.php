<?php

use App\Models\DiscAnswer;
use App\Models\DiscQuestionGroup;
use App\Services\DiscScoringService;
use Illuminate\Validation\ValidationException;

test('uniform most and least answers are tallied correctly', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'D', leastCode: 'C');

    $this->post(route('test.submit', $attempt));

    $result = $attempt->refresh()->result;
    expect($result->raw_most_scores)->toEqual(['D' => 24, 'I' => 0, 'S' => 0, 'C' => 0]);
    expect($result->raw_least_scores)->toEqual(['D' => 0, 'I' => 0, 'S' => 0, 'C' => 24]);
    expect($result->raw_change_scores)->toEqual(['D' => 24, 'I' => 0, 'S' => 0, 'C' => -24]);
    expect($result->primary_dimension)->toBe('D');
});

test('balanced answers produce zero change and a balanced pattern', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $version = $attempt->version()->firstOrFail();
    $groups = DiscQuestionGroup::where('disc_test_version_id', $version->id)
        ->orderBy('group_number')
        ->get();

    foreach ($groups as $group) {
        $items = $group->items()->orderBy('sort_order')->get();
        $byDimension = [];
        foreach ($items as $item) {
            $byDimension[$item->dimension->code] = $item;
        }

        $mostKey = ['D', 'I', 'S', 'C'][$group->group_number % 4];
        $leastKey = ['C', 'S', 'I', 'D'][$group->group_number % 4];

        DiscAnswer::create([
            'disc_attempt_id' => $attempt->id,
            'disc_question_group_id' => $group->id,
            'most_item_id' => $byDimension[$mostKey]->id,
            'least_item_id' => $byDimension[$leastKey]->id,
            'answered_at' => now(),
        ]);
    }

    $this->post(route('test.submit', $attempt))->assertRedirect(route('result.show', $attempt));

    $result = $attempt->refresh()->result;
    expect(array_unique($result->raw_most_scores))->toHaveCount(1);
    expect(array_unique($result->raw_least_scores))->toHaveCount(1);
    expect(array_unique($result->raw_change_scores))->toHaveCount(1);
    $changeScores = $result->raw_change_scores;
    expect((float) reset($changeScores))->toBe(0.0);
    expect($result->has_official_norms)->toBeFalse();
    expect($result->converted_scores)->toBeNull();
    expect($result->pattern)->not->toBeNull();
    expect($result->pattern->code)->toBe('BALANCED');
    expect($result->primary_dimension)->toBe('D');
});

test('no fabricated norm data is stored', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'S', leastCode: 'D');

    $this->post(route('test.submit', $attempt));

    $result = $attempt->refresh()->result;
    expect($result->has_official_norms)->toBeFalse();
    expect($result->converted_scores)->toBeNull();
});

test('instrument and algorithm versions are snapshotted', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'I', leastCode: 'S');

    $this->post(route('test.submit', $attempt));

    $result = $attempt->refresh()->result;
    expect($result->disc_test_version_id)->toBe($attempt->disc_test_version_id);
    expect($result->instrument_version)->toBe($attempt->version->version_number);
    expect($result->scoring_breakdown['rule_key'])->toBe('most_least_change_v1');
});

test('service rejects an answer where most equals least', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $group = DiscQuestionGroup::where('group_number', 1)->firstOrFail();
    $items = $group->items()->orderBy('sort_order')->get();

    DiscAnswer::create([
        'disc_attempt_id' => $attempt->id,
        'disc_question_group_id' => $group->id,
        'most_item_id' => $items[0]->id,
        'least_item_id' => $items[0]->id,
        'answered_at' => now(),
    ]);

    expect(fn () => app(DiscScoringService::class)->scoreAndPersist($attempt))
        ->toThrow(ValidationException::class);
});

test('scoring is deterministic for identical answers', function (): void {
    seedDiscDevelopmentData();

    $first = createAttempt();
    withAttemptSession($first);
    fillUniformAnswers($first, mostCode: 'D', leastCode: 'S');
    $this->post(route('test.submit', $first));

    $second = createAttempt('Peserta Kedua');
    withAttemptSession($second);
    fillUniformAnswers($second, mostCode: 'D', leastCode: 'S');
    $this->post(route('test.submit', $second));

    $a = $first->refresh()->result;
    $b = $second->refresh()->result;

    expect($a->raw_most_scores)->toBe($b->raw_most_scores);
    expect($a->raw_least_scores)->toBe($b->raw_least_scores);
    expect($a->raw_change_scores)->toBe($b->raw_change_scores);
    expect($a->primary_dimension)->toBe($b->primary_dimension);
});

test('a dominant single dimension pattern is matched', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'C', leastCode: 'D');

    $this->post(route('test.submit', $attempt));

    $result = $attempt->refresh()->result;
    expect($result->primary_dimension)->toBe('C');
    expect($result->pattern)->not->toBeNull();
    expect($result->pattern->pattern_type)->not->toBe('BALANCED');
});
