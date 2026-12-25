<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('privacy_policy_version', 32)->nullable()->after('consented_at');
            $table->string('terms_version', 32)->nullable()->after('privacy_policy_version');
            $table->timestamp('privacy_policy_accepted_at')->nullable()->after('terms_version');
            $table->timestamp('terms_accepted_at')->nullable()->after('privacy_policy_accepted_at');
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn([
                'privacy_policy_version',
                'terms_version',
                'privacy_policy_accepted_at',
                'terms_accepted_at',
            ]);
        });
    }
};
