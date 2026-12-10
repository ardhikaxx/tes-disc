<?php

use App\Models\DiscQuestionGroup;
use App\Models\User;

test('participant cannot take a test without starting one', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();

    $this->get(route('test.take', $attempt))->assertForbidden();
});

test('participant cannot review without starting one', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();

    $this->get(route('test.review', $attempt))->assertForbidden();
});

test('participant cannot submit without starting one', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();

    $this->post(route('test.submit', $attempt))->assertForbidden();
});

test('participant cannot save answers without starting one', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    $group = DiscQuestionGroup::where('group_number', 1)->firstOrFail();
    $items = $group->items()->orderBy('sort_order')->get();

    $this->post(route('test.save-answer', $attempt), [
        'group_id' => $group->id,
        'most_item_id' => $items[0]->id,
        'least_item_id' => $items[1]->id,
    ])->assertForbidden();
});

test('participant cannot view a result without starting one', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'D', leastCode: 'C');
    $this->post(route('test.submit', $attempt));

    $this->flushSession();

    $this->get(route('result.show', $attempt))->assertForbidden();
});

test('another session token does not grant access', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();

    $this->withSession(['disc_attempt_tokens' => ['some-other-token']])
        ->get(route('test.take', $attempt))
        ->assertForbidden();
});

test('session token grants access to own attempt', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);

    $this->get(route('test.take', $attempt))->assertOk();
});

test('admin can view any result without a session token', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'I', leastCode: 'C');
    $this->post(route('test.submit', $attempt));

    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $this->actingAs($admin);
    $this->flushSession();

    $this->get(route('result.show', $attempt))->assertOk();
});

test('non admin authenticated user cannot view foreign result', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'I', leastCode: 'C');
    $this->post(route('test.submit', $attempt));

    $participant = User::factory()->create(['role' => 'user', 'is_active' => true]);
    $this->actingAs($participant);
    $this->flushSession();

    $this->get(route('result.show', $attempt))->assertForbidden();
});

test('random token does not resolve to an attempt', function (): void {
    $this->get(route('test.take', 'token-tidak-ada'))->assertNotFound();
});

test('completed attempt cannot be edited through save answer', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'D', leastCode: 'C');
    $this->post(route('test.submit', $attempt));

    $group = DiscQuestionGroup::where('group_number', 1)->firstOrFail();
    $items = $group->items()->orderBy('sort_order')->get();

    $this->post(route('test.save-answer', $attempt), [
        'group_id' => $group->id,
        'most_item_id' => $items[0]->id,
        'least_item_id' => $items[1]->id,
    ])->assertSessionHasErrors('attempt');
});

test('completed attempt redirects to result instead of the test page', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'D', leastCode: 'C');
    $this->post(route('test.submit', $attempt));

    $this->get(route('test.take', $attempt))->assertRedirect(route('result.show', $attempt));
    $this->get(route('test.review', $attempt))->assertRedirect(route('result.show', $attempt));
});
