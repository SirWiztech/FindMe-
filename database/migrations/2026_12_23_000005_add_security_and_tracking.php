<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->string('whatsapp_group_url')->nullable()->after('name');
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->after('photo_path');
            $table->text('host_device')->nullable()->after('ip_address');
            $table->string('timezone', 64)->nullable()->after('host_device');
        });

        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->index();
            $table->string('country')->nullable();
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            $table->string('isp')->nullable();
            $table->string('device')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('host')->nullable();
            $table->string('method', 10);
            $table->text('path');
            $table->text('query')->nullable();
            $table->string('attack_type');
            $table->unsignedSmallInteger('status_code')->default(0);
            $table->timestamp('created_at')->nullable()->index();
        });

        Schema::create('blocked_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->unique();
            $table->string('country')->nullable();
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            $table->string('isp')->nullable();
            $table->string('reason')->nullable();
            $table->unsignedInteger('attempts')->default(1);
            $table->timestamp('blocked_at')->nullable();
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('security_events');

        Schema::table('businesses', function (Blueprint $table) {
            $table->dropColumn(['ip_address', 'host_device', 'timezone']);
        });

        Schema::table('cities', function (Blueprint $table) {
            $table->dropColumn('whatsapp_group_url');
        });
    }
};
