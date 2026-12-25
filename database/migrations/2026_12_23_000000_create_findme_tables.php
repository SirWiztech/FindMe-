<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::create('cities', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique();
        });
        Schema::create('contact_files', function (Blueprint $t) {
            $t->id(); $t->foreignId('city_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('number'); $t->timestamps();
            $t->unique(['city_id', 'number']);
        });
        Schema::create('contacts', function (Blueprint $t) {
            $t->id(); $t->foreignId('contact_file_id')->constrained()->cascadeOnDelete();
            $t->string('business_name'); $t->string('phone', 20);
            $t->timestamp('consented_at'); $t->timestamps();
            $t->unique(['contact_file_id', 'phone']);
        });
        Schema::create('businesses', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('city_id')->constrained();
            $t->string('name'); $t->string('category'); $t->string('group');
            $t->string('services', 500); $t->string('address'); $t->string('phone', 20);
            $t->string('photo_path')->nullable(); $t->timestamps();
        });
        Schema::create('reports', function (Blueprint $t) {
            $t->id(); $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->string('ip', 45); $t->timestamp('resolved_at')->nullable(); $t->timestamps();
            $t->unique(['business_id', 'ip']);
        });
        foreach (['Onitsha', 'Awka', 'Nnewi', 'Asaba', 'Aba', 'Abuja', 'Kano', 'Ibadan', 'Port Harcourt', 'Enugu', 'Benin', 'Calabar'] as $name) {
            DB::table('cities')->insert(['name' => $name]);
        }
    }

    public function down(): void
    {
        foreach (['reports', 'businesses', 'contacts', 'contact_files', 'cities'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
