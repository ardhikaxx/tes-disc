<?php

use App\Enums\VersionStatus;
use App\Models\DiscQuestionGroup;
use App\Models\DiscTest;
use App\Models\DiscTestVersion;
use App\Models\User;

function actingAdmin(): User
{
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    test()->actingAs($admin);

    return $admin;
}

test('guest is redirected from admin dashboard to login', function (): void {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

test('admin dashboard renders with statistics', function (): void {
    seedDiscDevelopmentData();
    actingAdmin();

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard');
});

test('instrument list page renders', function (): void {
    seedDiscDevelopmentData();
    actingAdmin();

    $this->get(route('admin.tests.index'))
        ->assertOk()
        ->assertSee('Instrumen Tes');
});

test('question group management page renders', function (): void {
    seedDiscDevelopmentData();
    $version = DiscTestVersion::where('status', VersionStatus::Published->value)->firstOrFail();
    actingAdmin();

    $this->get(route('admin.versions.groups.index', $version))
        ->assertOk()
        ->assertSee('Kelompok');
});

test('participant list page renders', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'D', leastCode: 'C');
    $this->post(route('test.submit', $attempt));

    actingAdmin();

    $this->get(route('admin.participants.index'))
        ->assertOk()
        ->assertSee('Peserta');
});

test('participant detail page renders', function (): void {
    seedDiscDevelopmentData();
    $attempt = createAttempt();
    withAttemptSession($attempt);
    fillUniformAnswers($attempt, mostCode: 'D', leastCode: 'C');
    $this->post(route('test.submit', $attempt));

    actingAdmin();

    $this->get(route('admin.participants.show', $attempt))->assertOk();
});

test('settings page renders and accepts updates', function (): void {
    seedDiscDevelopmentData();
    actingAdmin();

    $this->get(route('admin.settings.edit'))->assertOk();

    $this->put(route('admin.settings.update'), [
        'site_name' => 'DISC Insight Baru',
        'default_estimated_minutes' => 10,
    ])->assertRedirect();
});

test('interpretation management page renders', function (): void {
    seedDiscDevelopmentData();
    actingAdmin();

    $this->get(route('admin.interpretations.index'))
        ->assertOk()
        ->assertSee('Interpretasi');
});

test('locked version rejects question group changes', function (): void {
    seedDiscDevelopmentData();
    $version = DiscTestVersion::where('status', VersionStatus::Published->value)->firstOrFail();

    $attempt = createAttempt();
    expect($version->refresh()->isLocked())->toBeTrue();

    actingAdmin();

    $this->from(route('admin.versions.groups.index', $version))
        ->post(route('admin.versions.groups.store', $version), [
            'group_number' => 99,
            'prompt_text' => 'Pernyataan uji terkunci',
            'sort_order' => 99,
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.versions.groups.index', $version))
        ->assertSessionHas('error');

    expect(DiscQuestionGroup::where('group_number', 99)->exists())->toBeFalse();
});

test('unlocked version allows question group creation', function (): void {
    seedDiscDevelopmentData();
    $version = DiscTestVersion::where('status', VersionStatus::Published->value)->firstOrFail();
    actingAdmin();

    $this->post(route('admin.versions.groups.store', $version), [
        'group_number' => 99,
        'prompt_text' => 'Kelompok baru',
        'sort_order' => 99,
        'is_active' => 1,
    ]);

    expect(DiscQuestionGroup::where('group_number', 99)->exists())->toBeTrue();
});

test('version clone creates an independent draft copy', function (): void {
    seedDiscDevelopmentData();
    $source = DiscTestVersion::where('status', VersionStatus::Published->value)->firstOrFail();
    actingAdmin();

    $this->post(route('admin.versions.clone', $source), [
        'version_number' => '1.1.0',
    ])->assertRedirect();

    $cloned = DiscTestVersion::where('version_number', '1.1.0')->firstOrFail();
    expect($cloned->status)->toBe(VersionStatus::Draft);
    expect($cloned->id)->not->toBe($source->id);
    expect($cloned->questionGroups()->count())->toBe($source->questionGroups()->count());
});

test('published version rejects clone with duplicate version number', function (): void {
    seedDiscDevelopmentData();
    $source = DiscTestVersion::where('status', VersionStatus::Published->value)->firstOrFail();
    actingAdmin();

    $this->post(route('admin.versions.clone', $source), [
        'version_number' => $source->version_number,
    ])->assertSessionHasErrors('version_number');
});

test('old results stay stable after cloning and publishing a new version', function (): void {
    seedDiscDevelopmentData();

    $oldAttempt = createAttempt();
    withAttemptSession($oldAttempt);
    fillUniformAnswers($oldAttempt, mostCode: 'D', leastCode: 'C');
    $this->post(route('test.submit', $oldAttempt));

    $oldResult = $oldAttempt->refresh()->result;
    $oldVersionNumber = $oldResult->instrument_version;
    $oldScores = $oldResult->raw_change_scores;

    $source = DiscTestVersion::where('status', VersionStatus::Published->value)->firstOrFail();

    actingAdmin();

    $this->post(route('admin.versions.clone', $source), [
        'version_number' => '2.0.0',
    ])->assertRedirect();

    $cloned = DiscTestVersion::where('version_number', '2.0.0')->firstOrFail();
    $this->post(route('admin.versions.publish', $cloned))->assertRedirect();

    expect($cloned->refresh()->status)->toBe(VersionStatus::Published);
    expect($source->refresh()->status)->toBe(VersionStatus::Archived);

    $newAttempt = createAttempt();
    withAttemptSession($newAttempt);
    expect($newAttempt->disc_test_version_id)->toBe($cloned->id);

    fillUniformAnswers($newAttempt, mostCode: 'C', leastCode: 'D');
    $this->post(route('test.submit', $newAttempt));

    $newResult = $newAttempt->refresh()->result;
    expect($newResult->instrument_version)->toBe('2.0.0');
    expect($newResult->raw_change_scores)->not->toBe($oldScores);

    $oldResult->refresh();
    expect($oldResult->instrument_version)->toBe($oldVersionNumber);
    expect($oldResult->raw_change_scores)->toBe($oldScores);
});

test('non admin user is blocked from admin routes', function (): void {
    $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

    $this->actingAs($user)->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    $this->actingAs($user)->get(route('admin.tests.index'))->assertRedirect(route('admin.login'));
    $this->actingAs($user)->get(route('admin.participants.index'))->assertRedirect(route('admin.login'));
});

test('instrument create page renders for admins', function (): void {
    seedDiscDevelopmentData();
    actingAdmin();

    $this->get(route('admin.tests.create'))->assertOk();
});

test('test model exposes active test lookup', function (): void {
    seedDiscDevelopmentData();

    $test = DiscTest::query()->where('slug', 'disc-insight-forced-choice')->firstOrFail();

    expect($test->resolveActiveVersion())->not->toBeNull();
});
