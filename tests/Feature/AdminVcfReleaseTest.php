<?php

use App\Mail\CityVcfWaitlistConfirmation;
use App\Models\Contact;
use App\Models\ContactFile;
use App\Models\User;
use App\Services\SettingsService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;

function postCityJoin($test, string $businessName, string $phone, string $email)
{
    return $test->post('/join', [
        'city' => 'Onitsha',
        'business_name' => $businessName,
        'whatsapp' => $phone,
        'email' => $email,
        'consent' => true,
        'privacy_policy' => true,
        'terms' => true,
    ]);
}

test('admin sets a custom target, releases the full file, and the released download appears on the city card', function () {
    Mail::fake();

    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post('/admin/files/target', ['city' => 'Onitsha', 'target' => 2])
        ->assertRedirect();

    $file = ContactFile::firstOrFail();
    expect($file->target_count)->toBe(2)
        ->and($file->released_at)->toBeNull();

    postCityJoin($this, 'Ada Fabrics', '0803 000 0001', 'ada@example.com')->assertRedirect();
    postCityJoin($this, 'Chidi Stores', '0803 000 0002', 'chidi@example.com')->assertRedirect();

    postCityJoin($this, 'Late Joiner', '0803 000 0003', 'late@example.com')
        ->assertSessionHasErrors('city');

    $this->actingAs($admin)
        ->post('/admin/files/release', ['city' => 'Onitsha'])
        ->assertRedirect();

    $file->refresh();
    expect($file->released_at)->not->toBeNull()
        ->and($file->released_by)->toBe($admin->id);

    $download = $this->get(route('files.released', $file));
    $download->assertOk();
    expect($download->streamedContent())->toContain('Ada Fabrics')->toContain('Chidi Stores');

    $this->withoutVite();
    $this->get('/cities')->assertInertia(fn (Assert $page) => $page
        ->component('Cities')
        ->where('cities.0.name', 'Onitsha')
        ->where('cities.0.target', 2)
        ->where('cities.0.downloadUrl', route('files.released', $file)));
});

test('a full file cannot be downloaded before the admin releases it', function () {
    Mail::fake();

    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post('/admin/files/target', ['city' => 'Onitsha', 'target' => 1])
        ->assertRedirect();

    postCityJoin($this, 'Ada Fabrics', '0803 000 0001', 'ada@example.com')->assertRedirect();

    $contact = Contact::firstOrFail();
    $file = $contact->file;

    $this->withoutVite();
    $this->withSession(['just_joined' => true])
        ->get(URL::temporarySignedRoute('files.show', now()->addMinutes(5), $contact))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Download')
            ->where('target', 1)
            ->where('isReleased', false)
            ->where('url', ''));

    $this->get(route('files.released', $file))->assertNotFound();

    $signed = URL::temporarySignedRoute('files.vcf', now()->addHour(), $contact);
    $this->get($signed)->assertNotFound();
});

test('admin can update the whatsapp group link and it is used in the mail and modal', function () {
    Mail::fake();
    config(['findme.whatsapp_waitlist_url' => 'https://chat.whatsapp.com/from-env']);

    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post('/admin/settings/whatsapp-group-link', [
            'whatsapp_group_url' => 'https://chat.whatsapp.com/admin-set',
        ])
        ->assertRedirect();

    expect(app(SettingsService::class)->whatsappGroupUrl())
        ->toBe('https://chat.whatsapp.com/admin-set');

    postCityJoin($this, 'Ada Fabrics', '0803 000 0001', 'ada@example.com')->assertRedirect();

    Mail::assertQueued(CityVcfWaitlistConfirmation::class, function (CityVcfWaitlistConfirmation $mail) {
        return $mail->hasTo('ada@example.com')
            && $mail->whatsappUrl === 'https://chat.whatsapp.com/admin-set';
    });

    $contact = Contact::firstOrFail();

    $this->withoutVite();
    $this->withSession(['just_joined' => true])
        ->get(URL::temporarySignedRoute('files.show', now()->addMinutes(5), $contact))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Download')
            ->where('whatsappUrl', 'https://chat.whatsapp.com/admin-set'));
});

test('non-admin users cannot set targets, release files, or change the whatsapp link', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/admin/files/target', ['city' => 'Onitsha', 'target' => 5])
        ->assertForbidden();

    $this->actingAs($user)
        ->post('/admin/files/release', ['city' => 'Onitsha'])
        ->assertForbidden();

    $this->actingAs($user)
        ->post('/admin/settings/whatsapp-group-link', [
            'whatsapp_group_url' => 'https://chat.whatsapp.com/nope',
        ])
        ->assertForbidden();
});
