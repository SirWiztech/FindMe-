<?php

use App\Models\Business;
use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Inertia\Testing\AssertableInertia as Assert;

test('responses include security headers', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeaderMissing('Strict-Transport-Security'); // HSTS only over HTTPS
});

test('shared auth user never exposes OTP hashes or password material', function () {
    $user = User::factory()->create();
    $user->forceFill([
        'email_verification_code' => 'hashed-email-code',
        'password_otp_code' => 'hashed-password-code',
    ])->save();

    $this->withoutVite();
    $this->actingAs($user)
        ->get('/profile')
        ->assertInertia(fn (Assert $page) => $page
            ->where('auth.user.email', $user->email)
            ->missing('auth.user.password')
            ->missing('auth.user.email_verification_code')
            ->missing('auth.user.password_otp_code')
            ->missing('auth.user.password_otp_expires_at')
            ->missing('auth.user.password_otp_attempts'));

    expect($user->fresh()->toArray())->not->toHaveKeys([
        'password_otp_code', 'email_verification_code', 'password',
    ]);
});

test('sitemap lists static pages and business listings', function () {
    $city = City::firstOrCreate(['name' => 'Onitsha']);
    $business = Business::create([
        'user_id' => User::factory()->create()->id,
        'city_id' => $city->id,
        'name' => 'Sitemap Biz',
        'category' => 'Food',
        'group' => 'Food',
        'services' => 'Food',
        'address' => 'Main Market',
        'phone' => '2348030000000',
    ]);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee('/business/'.$business->id, false)
        ->assertSee('/directory', false);
});

test('svg uploads are rejected for business photos', function () {
    Category::firstOrCreate(['name' => 'Food'], ['slug' => 'food', 'icon' => 'utensils', 'sort_order' => 1]);
    City::firstOrCreate(['name' => 'Onitsha']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/add-business', [
            'name' => 'Svg Biz',
            'category' => 'Food',
            'services' => 'Food',
            'address' => 'Onitsha, Main Market',
            'whatsapp' => '08030000000',
            'photo' => UploadedFile::fake()->create('evil.svg', 10, 'image/svg+xml'),
        ])
        ->assertSessionHasErrors('photo');
});
