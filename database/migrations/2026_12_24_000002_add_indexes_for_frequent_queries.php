<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->index(['city_id', 'created_at'], 'businesses_city_created_idx');
            $table->index('category_id', 'businesses_category_idx');
            $table->index('user_id', 'businesses_user_idx');
            $table->index('created_at', 'businesses_created_idx');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->index(['contact_file_id', 'created_at'], 'contacts_file_created_idx');
        });

        Schema::table('contact_files', function (Blueprint $table) {
            $table->index('released_at', 'contact_files_released_idx');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->index('resolved_at', 'reports_resolved_idx');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index('sort_order', 'categories_sort_order_idx');
        });

        Schema::table('security_events', function (Blueprint $table) {
            $table->index(['ip', 'created_at'], 'security_events_ip_created_idx');
            $table->index(['attack_type', 'created_at'], 'security_events_attack_created_idx');
        });

        Schema::table('blocked_ips', function (Blueprint $table) {
            $table->index('blocked_at', 'blocked_ips_blocked_at_idx');
        });
    }

    public function down(): void
    {
        Schema::table('blocked_ips', function (Blueprint $table) {
            $table->dropIndex('blocked_ips_blocked_at_idx');
        });

        Schema::table('security_events', function (Blueprint $table) {
            $table->dropIndex('security_events_ip_created_idx');
            $table->dropIndex('security_events_attack_created_idx');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_sort_order_idx');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex('reports_resolved_idx');
        });

        Schema::table('contact_files', function (Blueprint $table) {
            $table->dropIndex('contact_files_released_idx');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->dropIndex('contacts_file_created_idx');
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->dropIndex('businesses_city_created_idx');
            $table->dropIndex('businesses_category_idx');
            $table->dropIndex('businesses_user_idx');
            $table->dropIndex('businesses_created_idx');
        });
    }
};
