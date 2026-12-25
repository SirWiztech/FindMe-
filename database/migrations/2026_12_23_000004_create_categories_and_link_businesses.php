<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('icon', 64)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            ['Food', 'utensils', 10],
            ['Fashion', 'shirt', 20],
            ['Repairs', 'wrench', 30],
            ['Health', 'heart-pulse', 40],
            ['Transport', 'car', 50],
            ['Education', 'graduation-cap', 60],
            ['Shopping', 'shopping-bag', 70],
            ['Services', 'sparkles', 80],
            ['Other', 'tag', 90],
        ];

        foreach ($defaults as [$name, $icon, $sortOrder]) {
            DB::table('categories')->insert([
                'name' => $name,
                'slug' => Str::slug($name),
                'icon' => $icon,
                'sort_order' => $sortOrder,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        Schema::table('businesses', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('group')->constrained()->nullOnDelete();
        });

        $categories = DB::table('categories')->get();

        foreach (DB::table('businesses')->get() as $business) {
            $match = $categories->first(fn ($c) => Str::lower($c->name) === Str::lower((string) ($business->group ?? '')))
                ?? $categories->first(fn ($c) => Str::lower($c->name) === Str::lower((string) ($business->category ?? '')));

            if ($match) {
                DB::table('businesses')->where('id', $business->id)->update(['category_id' => $match->id]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });

        Schema::dropIfExists('categories');
    }
};
