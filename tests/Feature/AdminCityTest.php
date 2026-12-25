<?php

use App\Models\User;
use App\Services\CityFileService;
use Inertia\Testing\AssertableInertia as Assert;

test('admin can add a city and it appears in the public city summaries', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post('/admin/cities', ['name' => '  Owerri  '])
        ->assertRedirect();

    $this->assertDatabaseHas('cities', ['name' => 'Owerri']);

    expect(collect(app(CityFileService::class)->summaries())->pluck('name'))
        ->toContain('Owerri');

    $this->withoutVite();
    $this->get('/cities')->assertInertia(fn (Assert $page) => $page
        ->component('Cities')
        ->where('cities', fn ($cities) => collect($cities)->contains('name', 'Owerri')));
});

test('duplicate city names are rejected', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post('/admin/cities', ['name' => 'Awka'])
        ->assertSessionHasErrors('name');
});

test('non-admin users cannot add cities', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/admin/cities', ['name' => 'Owerri'])
        ->assertForbidden();

    $this->assertDatabaseMissing('cities', ['name' => 'Owerri']);
});
