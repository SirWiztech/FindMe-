<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

test('findme admin command creates an admin from env credentials', function () {
    config([
        'findme.admin_name' => 'FindMe Admin',
        'findme.admin_email' => 'boss@findme.test',
        'findme.admin_password' => 'correct-horse-battery',
    ]);

    expect(Artisan::call('findme:admin'))->toBe(0);

    $this->assertDatabaseHas('users', [
        'email' => 'boss@findme.test',
        'name' => 'FindMe Admin',
        'is_admin' => 1,
    ]);

    expect(Auth::attempt([
        'email' => 'boss@findme.test',
        'password' => 'correct-horse-battery',
    ]))->toBeTrue();

    expect(User::where('email', 'boss@findme.test')->first()->is_admin)->toBeTrue();
});

test('admin login accepts env credentials and provisions the admin account', function () {
    config([
        'findme.admin_name' => 'FindMe Admin',
        'findme.admin_email' => 'boss@findme.test',
        'findme.admin_password' => 'correct-horse-battery',
        'services.turnstile.site_key' => null,
        'services.turnstile.secret_key' => null,
    ]);

    $this->assertDatabaseMissing('users', ['email' => 'boss@findme.test']);

    $this->post('/admin/login', [
        'email' => 'boss@findme.test',
        'password' => 'correct-horse-battery',
        'turnstile' => 'test-token',
    ])->assertRedirect(route('admin.overview'));

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', ['email' => 'boss@findme.test', 'is_admin' => 1]);
});

test('findme admin command fails safely when env credentials are missing', function () {
    config([
        'findme.admin_email' => null,
        'findme.admin_password' => null,
    ]);

    expect(Artisan::call('findme:admin'))->toBe(1);

    $this->assertDatabaseMissing('users', ['is_admin' => 1]);
});
