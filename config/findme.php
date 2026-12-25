<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WhatsApp waitlist group link
    |--------------------------------------------------------------------------
    |
    | This invite link is shown in the post-join confirmation modal and in
    | the confirmation email. Set FINDME_WHATSAPP_WAITLIST_URL in .env to
    | your real WhatsApp group invite link before going to production.
    |
    */

    'whatsapp_waitlist_url' => env('FINDME_WHATSAPP_WAITLIST_URL'),

    /*
    |--------------------------------------------------------------------------
    | Legal document versions
    |--------------------------------------------------------------------------
    |
    | These versions are stamped on every contact at join time when the
    | participant accepts the Privacy Policy and Terms of Use, forming an
    | audit trail of which wording they agreed to.
    |
    */

    'privacy_policy_version' => env('FINDME_PRIVACY_POLICY_VERSION', '2026-12-23'),
    'terms_version' => env('FINDME_TERMS_VERSION', '2026-12-23'),
    'privacy_contact_email' => env('FINDME_PRIVACY_CONTACT_EMAIL', env('MAIL_FROM_ADDRESS')),

    /*
    |--------------------------------------------------------------------------
    | Admin credentials
    |--------------------------------------------------------------------------
    |
    | Used by `php artisan findme:admin` to create or promote the admin
    | user. Keep the plaintext password only in .env — never commit it.
    |
    */

    'admin_name' => env('FINDME_ADMIN_NAME', 'FindMe Admin'),
    'admin_email' => env('FINDME_ADMIN_EMAIL'),
    'admin_password' => env('FINDME_ADMIN_PASSWORD'),
];
