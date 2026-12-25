<?php

use App\Models\Business;
use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function listingFixtures(): array
{
    $category = Category::firstOrCreate(
        ['name' => 'Food'],
        ['slug' => 'food', 'icon' => 'utensils', 'sort_order' => 1],
    );
    $city = City::firstOrCreate(['name' => 'Onitsha']);

    return [$category, $city];
}

function makeListing(User $user, City $city): Business
{
    return Business::create([
        'user_id' => $user->id,
        'city_id' => $city->id,
        'name' => 'Ada Fabrics',
        'category' => 'Food',
        'group' => 'Food',
        'services' => 'Ankara, lace, aso ebi',
        'address' => 'Main Market',
        'phone' => '2348030000000',
    ]);
}

test('account settings page lists the signed-in user businesses', function () {
    [, $city] = listingFixtures();
    $user = User::factory()->create();
    $business = makeListing($user, $city);
    makeListing(User::factory()->create(), $city); // another user's listing must not appear

    $this->withoutVite();
    $this->actingAs($user)->get('/profile')->assertInertia(fn (Assert $page) => $page
        ->component('Profile/Edit')
        ->where('listings.0.id', $business->id)
        ->where('listings.0.name', 'Ada Fabrics')
        ->missing('listings.1'));
});

test('owner can delete their listing from account settings', function () {
    [, $city] = listingFixtures();
    $user = User::factory()->create();
    $business = makeListing($user, $city);

    $this->actingAs($user)
        ->delete("/profile/listings/{$business->id}")
        ->assertRedirect('/profile')
        ->assertSessionHas('toast.title', 'Deleted Successfully');

    $this->assertDatabaseMissing('businesses', ['id' => $business->id]);
});

test('user cannot delete another user listing', function () {
    [, $city] = listingFixtures();
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $business = makeListing($owner, $city);

    $this->actingAs($other)
        ->delete("/profile/listings/{$business->id}")
        ->assertForbidden();

    $this->assertDatabaseHas('businesses', ['id' => $business->id]);
});

test('guest cannot delete a listing', function () {
    [, $city] = listingFixtures();
    $business = makeListing(User::factory()->create(), $city);

    $this->delete("/profile/listings/{$business->id}")
        ->assertRedirect('/login');

    $this->assertDatabaseHas('businesses', ['id' => $business->id]);
});

test('owner can update their listing', function () {
    listingFixtures();
    $user = User::factory()->create();
    $city = City::where('name', 'Onitsha')->firstOrFail();
    $business = makeListing($user, $city);

    $this->actingAs($user)
        ->patch("/profile/listings/{$business->id}", [
            'name' => 'Ada Fabrics Updated',
            'category' => 'Food',
            'services' => 'Ankara and lace',
            'address' => 'Onitsha, Main Market',
            'whatsapp' => '08030000000',
            'timezone' => 'Africa/Lagos',
        ])
        ->assertRedirect("/business/{$business->id}")
        ->assertSessionHas('toast.title', 'Edited Successfully');

    $this->assertDatabaseHas('businesses', ['id' => $business->id, 'name' => 'Ada Fabrics Updated']);
});

test('business location with an unlisted place name is accepted', function () {
    listingFixtures();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/add-business', [
            'name' => 'Enugu Bakery',
            'category' => 'Food',
            'services' => 'Bread and pastries',
            'address' => 'Enugu, Charter House',
            'whatsapp' => '08030000000',
            'timezone' => 'Africa/Lagos',
        ])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('cities', ['name' => 'Enugu']);
    $this->assertDatabaseHas('businesses', ['name' => 'Enugu Bakery', 'city_id' => City::where('name', 'Enugu')->value('id')]);
});

test('business location with only a place name is accepted', function () {
    listingFixtures();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/add-business', [
            'name' => 'Awka Tailor',
            'category' => 'Food',
            'services' => 'Tailoring',
            'address' => 'Awka',
            'whatsapp' => '08030000000',
            'timezone' => 'Africa/Lagos',
        ])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('cities', ['name' => 'Awka']);
    $this->assertDatabaseHas('businesses', ['name' => 'Awka Tailor', 'city_id' => City::where('name', 'Awka')->value('id')]);
});

test('product amount is stored with the naira symbol', function () {
    Storage::fake('public');
    listingFixtures();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/add-business', [
            'name' => 'Ada Fabrics',
            'category' => 'Food',
            'services' => 'Ankara, lace, aso ebi',
            'address' => 'Onitsha, Main Market',
            'whatsapp' => '08030000000',
            'timezone' => 'Africa/Lagos',
            'products' => [
                ['image' => UploadedFile::fake()->image('lace.jpg'), 'amount' => '5,000'],
                ['image' => UploadedFile::fake()->image('ankara.jpg'), 'amount' => '₦7,500'],
            ],
        ])
        ->assertSessionHasNoErrors();

    $business = Business::latest('id')->firstOrFail();
    expect($business->gallery[0]['amount'])->toBe('₦5,000')
        ->and($business->gallery[1]['amount'])->toBe('₦7,500');
});
