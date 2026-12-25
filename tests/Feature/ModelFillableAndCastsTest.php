<?php

use App\Models\Business;
use App\Models\City;
use App\Models\ContactFile;
use App\Models\Report;
use App\Models\User;

test('models use fillable attributes and casts like the user model', function () {
    $city = City::create(['name' => 'Test City']);
    $file = ContactFile::create(['city_id' => (string) $city->id, 'number' => '3']);

    expect($file->city_id)->toBe($city->id)
        ->and($file->number)->toBe(3);

    $contact = $file->contacts()->create([
        'business_name' => 'Ada Fabrics',
        'email' => 'ada@example.com',
        'phone' => '2348030000000',
        'consented_at' => '2026-01-02 03:04:05',
    ]);

    expect($contact->consented_at)->toBeInstanceOf(DateTimeInterface::class)
        ->and((new Business)->getFillable())->toContain('photo_path')
        ->and((new Business)->getCasts())->toMatchArray([
            'user_id' => 'integer',
            'city_id' => 'integer',
        ])
        ->and((new Report)->getCasts())->toMatchArray([
            'business_id' => 'integer',
            'resolved_at' => 'datetime',
        ])
        ->and((new User)->getFillable())->not->toContain('is_admin');

    $user = User::factory()->create();
    $user->forceFill(['is_admin' => 1])->save();

    expect($user->fresh()->is_admin)->toBeTrue();
});
