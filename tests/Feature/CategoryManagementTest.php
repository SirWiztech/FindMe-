<?php

use App\Models\Category;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('admin can add a category and it appears in the directory and add-business form', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post('/admin/categories', [
            'name' => 'Automotive',
            'icon' => 'car',
            'sort_order' => 15,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('categories', [
        'name' => 'Automotive',
        'slug' => 'automotive',
        'icon' => 'car',
        'sort_order' => 15,
    ]);

    $this->withoutVite();
    $this->get('/directory')->assertInertia(fn (Assert $page) => $page
        ->component('Directory')
        ->where('categories.0.name', 'Food')
        ->where('categories.1.name', 'Automotive')
        ->where('categories.1.icon', 'car'));

    $user = User::factory()->create();
    $category = Category::where('name', 'Automotive')->firstOrFail();

    $this->actingAs($user)
        ->post('/add-business', [
            'name' => 'Auto Hub',
            'category' => 'Automotive',
            'services' => 'Car repairs and diagnostics',
            'address' => 'Onitsha, Main Market',
            'whatsapp' => '0803 000 0009',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('businesses', [
        'name' => 'Auto Hub',
        'category' => 'Automotive',
        'group' => 'Automotive',
        'category_id' => $category->id,
    ]);
});

test('non-admin users cannot add or delete categories', function () {
    $user = User::factory()->create();
    $category = Category::where('name', 'Food')->firstOrFail();

    $this->actingAs($user)
        ->post('/admin/categories', ['name' => 'Hacked', 'icon' => 'tag'])
        ->assertForbidden();

    $this->actingAs($user)
        ->delete('/admin/categories/'.$category->id)
        ->assertForbidden();

    $this->assertDatabaseMissing('categories', ['name' => 'Hacked']);
    $this->assertDatabaseHas('categories', ['name' => 'Food']);
});

test('a category with listings cannot be deleted', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post('/admin/categories', ['name' => 'Pets', 'icon' => 'tag'])
        ->assertRedirect();

    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/add-business', [
            'name' => 'Pet Palace',
            'category' => 'Pets',
            'services' => 'Pet food and care',
            'address' => 'Onitsha, Main Market',
            'whatsapp' => '0803 000 0010',
        ])
        ->assertRedirect();

    $category = Category::where('name', 'Pets')->firstOrFail();

    $this->actingAs($admin)
        ->delete('/admin/categories/'.$category->id)
        ->assertSessionHasErrors('category');

    $this->assertDatabaseHas('categories', ['name' => 'Pets']);
});
