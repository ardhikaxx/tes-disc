<?php

use App\Enums\AttemptStatus;
use App\Models\DiscAnswer;
use App\Models\DiscAttempt;
use App\Models\DiscQuestionGroup;
use App\Models\DiscResult;
use App\Models\DiscTest;

function activeTestId(): int
{
    return DiscTest::query()->where('slug', 'disc-insight-forced-choice')->firstOrFail()->id;
}

test('starting the test creates an attempt and stores the token in session', function (): void {
    seedDiscDevelopmentData();

    $this->post(route('test.start'), [
        'disc_test_id' => activeTestId(),
        'participant_name' => 'Budi Santoso',
        'participant_email' => 'budi@example.com',
    ])->assertRedirect();

    $attempt = DiscAttempt::first();
    expect($attempt)->not->toBeNull();
    expect($attempt->status)->toBe(AttemptStatus::InProgress);
    expect($attempt->participant_name)->toBe('Budi Santoso');
    expect(session('disc_attempt_tokens'))->toBe([$attempt->attempt_token]);
});

test('identity form requires a name', function (): void {
    seedDiscDevelopmentData();

    $this->from(route('test.identity'))
        ->post(route('test.start'), [
            'disc_test_id' => activeTestId(),
            'participant_email' => 'tanpa-nama@example.com',
        ])
        ->assertRedirect(route('test.identity'))
        ->assertSessionHasErrors('participant_name');
});

test('email is optional', function (): void {
    seedDiscDevelopmentData();

    $this->post(route('test.start'), [
        'disc_test_id' => activeTestId(),
        'participant_name' => 'Tanpa Email',
    ])->assertRedirect();

    expect(DiscAttempt::first()->participant_email)->toBeNull();
});

test('save answer persists and moves current group pointer', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $group = DiscQuestionGroup::where('group_number', 1)->firstOrFail();
    $items = $group->items()->orderBy('sort_order')->get();

    $this->post(route('test.save-answer', $attempt), [
        'group_id' => $group->id,
        'most_item_id' => $items[0]->id,
        'least_item_id' => $items[1]->id,
        'current_group_number' => 2,
    ])->assertJsonPath('saved', true)
        ->assertJsonPath('answered_count', 1)
        ->assertJsonPath('total_groups', 24);

    expect($attempt->refresh()->current_group_number)->toBe(2);
    expect(DiscAnswer::where('disc_attempt_id', $attempt->id)->count())->toBe(1);
});

test('saving the same group twice updates rather than duplicates', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $group = DiscQuestionGroup::where('group_number', 1)->firstOrFail();
    $items = $group->items()->orderBy('sort_order')->get();

    $this->post(route('test.save-answer', $attempt), [
        'group_id' => $group->id,
        'most_item_id' => $items[0]->id,
        'least_item_id' => $items[1]->id,
    ])->assertOk();

    $this->post(route('test.save-answer', $attempt), [
        'group_id' => $group->id,
        'most_item_id' => $items[2]->id,
        'least_item_id' => $items[3]->id,
    ])->assertOk();

    expect(DiscAnswer::where('disc_attempt_id', $attempt->id)->count())->toBe(1);

    $answer = DiscAnswer::where('disc_attempt_id', $attempt->id)->first();
    expect($answer->most_item_id)->toBe($items[2]->id);
    expect($answer->least_item_id)->toBe($items[3]->id);
});

test('most and least cannot be the same item', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $group = DiscQuestionGroup::where('group_number', 1)->firstOrFail();
    $item = $group->items()->orderBy('sort_order')->first();

    $this->post(route('test.save-answer', $attempt), [
        'group_id' => $group->id,
        'most_item_id' => $item->id,
        'least_item_id' => $item->id,
    ])->assertSessionHasErrors('least_item_id');
});

test('items from another group are rejected', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $group = DiscQuestionGroup::where('group_number', 1)->firstOrFail();
    $foreignItem = DiscQuestionGroup::where('group_number', 2)->firstOrFail()->items()->first();

    $this->post(route('test.save-answer', $attempt), [
        'group_id' => $group->id,
        'most_item_id' => $foreignItem->id,
        'least_item_id' => $group->items()->orderBy('sort_order')->first()->id,
    ])->assertSessionHasErrors('items');
});

test('incomplete attempt cannot be submitted', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $group = DiscQuestionGroup::where('group_number', 1)->firstOrFail();
    $items = $group->items()->orderBy('sort_order')->get();

    DiscAnswer::create([
        'disc_attempt_id' => $attempt->id,
        'disc_question_group_id' => $group->id,
        'most_item_id' => $items[0]->id,
        'least_item_id' => $items[1]->id,
        'answered_at' => now(),
    ]);

    $this->post(route('test.submit', $attempt))
        ->assertRedirect(route('test.review', $attempt))
        ->assertSessionHasErrors('answers');

    expect($attempt->refresh()->status)->toBe(AttemptStatus::InProgress);
});

test('complete attempt submits and produces a result', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    fillUniformAnswers($attempt, mostCode: 'D', leastCode: 'C');

    $this->post(route('test.submit', $attempt))->assertRedirect(route('result.show', $attempt));

    $attempt->refresh();
    expect($attempt->status)->toBe(AttemptStatus::Completed);
    expect(DiscResult::where('disc_attempt_id', $attempt->id)->count())->toBe(1);
    expect($attempt->result)->not->toBeNull();
});

test('double submit is idempotent and keeps a single result row', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    fillUniformAnswers($attempt, mostCode: 'D', leastCode: 'C');

    $this->post(route('test.submit', $attempt))->assertRedirect(route('result.show', $attempt));
    $this->post(route('test.submit', $attempt))->assertRedirect(route('result.show', $attempt));

    expect(DiscResult::where('disc_attempt_id', $attempt->id)->count())->toBe(1);
    expect(DiscAttempt::where('id', $attempt->id)->count())->toBe(1);
});

test('most and least cannot be equal at submit time', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $version = $attempt->version()->firstOrFail();
    $groups = DiscQuestionGroup::where('disc_test_version_id', $version->id)
        ->orderBy('group_number')
        ->get();

    foreach ($groups as $group) {
        $items = $group->items()->orderBy('sort_order')->get();

        DiscAnswer::create([
            'disc_attempt_id' => $attempt->id,
            'disc_question_group_id' => $group->id,
            'most_item_id' => $items[0]->id,
            'least_item_id' => $items[0]->id,
            'answered_at' => now(),
        ]);
    }

    $this->post(route('test.submit', $attempt))
        ->assertRedirect(route('test.review', $attempt))
        ->assertSessionHasErrors('answers');

    expect(DiscResult::where('disc_attempt_id', $attempt->id)->count())->toBe(0);
});
