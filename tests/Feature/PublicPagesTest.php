<?php

use App\Models\DiscTest;

test('the landing page renders for guests', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('DISC');
});

test('the privacy page renders for guests', function () {
    $this->get(route('privacy'))
        ->assertOk();
});

test('the instructions page renders without a published instrument', function () {
    $this->get(route('test.instructions'))
        ->assertOk()
        ->assertSee('Instruksi Pengerjaan Tes DISC');
});

test('the identity page shows an empty state when no instrument is published', function () {
    $this->get(route('test.identity'))
        ->assertOk()
        ->assertSee('Belum Ada Instrumen Aktif');
});

test('the identity page offers the published instrument after seeding', function () {
    seedDiscDevelopmentData();

    $this->get(route('test.identity'))
        ->assertOk()
        ->assertSee('Identitas Peserta')
        ->assertSee('Nama Lengkap');
});

test('the instructions page links to the identity form once an instrument is published', function () {
    seedDiscDevelopmentData();

    $test = DiscTest::query()->where('slug', 'disc-insight-forced-choice')->firstOrFail();

    $this->get(route('test.instructions'))
        ->assertOk()
        ->assertSee(route('test.identity', ['test' => $test->slug]), false);
});
