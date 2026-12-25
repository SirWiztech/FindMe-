<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_files', function (Blueprint $table) {
            $table->unsignedInteger('target_count')->default(1000)->after('number');
            $table->timestamp('released_at')->nullable()->after('target_count');
            $table->foreignId('released_by')->nullable()->after('released_at')->constrained('users')->nullOnDelete();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');

        Schema::table('contact_files', function (Blueprint $table) {
            $table->dropForeign(['released_by']);
            $table->dropColumn(['target_count', 'released_at', 'released_by']);
        });
    }
};
