<?php

use App\Models\User;

test('guest is redirected to admin login', function (): void {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

test('admin login page renders', function (): void {
    $this->get(route('admin.login'))->assertOk()->assertSee('Masuk');
});

test('admin can login with valid credentials', function (): void {
    $user = User::factory()->create([
        'email' => 'admin@discinsight.test',
        'password' => 'password',
        'role' => 'admin',
        'is_active' => true,
    ]);

    $this->post(route('admin.login.store'), [
        'email' => 'admin@discinsight.test',
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('admin login rejects invalid credentials', function (): void {
    User::factory()->create([
        'email' => 'admin@discinsight.test',
        'password' => 'password',
        'role' => 'admin',
        'is_active' => true,
    ]);

    $this->from(route('admin.login'))
        ->post(route('admin.login.store'), [
            'email' => 'admin@discinsight.test',
            'password' => 'wrong-password',
        ])
        ->assertRedirect(route('admin.login'))
        ->assertSessionHasErrors('email');
});

test('admin login rate limit triggers after five attempts', function (): void {
    User::factory()->create([
        'email' => 'admin@discinsight.test',
        'password' => 'password',
        'role' => 'admin',
        'is_active' => true,
    ]);

    foreach (range(1, 5) as $i) {
        $this->post(route('admin.login.store'), [
            'email' => 'admin@discinsight.test',
            'password' => 'wrong-password',
        ]);
    }

    $this->post(route('admin.login.store'), [
        'email' => 'admin@discinsight.test',
        'password' => 'password',
    ])->assertStatus(429);
});

test('admin can logout', function (): void {
    $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    $this->actingAs($user)
        ->post(route('admin.logout'))
        ->assertRedirect(route('admin.login'));

    $this->assertGuest();
});

test('non admin user cannot access admin routes', function (): void {
    $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login'))
        ->assertSessionHas('error');
});

test('login page does not leak previous session', function (): void {
    $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    $this->actingAs($user)->get(route('admin.dashboard'))->assertOk();

    $this->post(route('admin.logout'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});
