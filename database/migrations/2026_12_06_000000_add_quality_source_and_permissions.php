<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * - Demandes : qualité (évaluée par l'équipe) et provenance (canal, site référent, page du formulaire, campagne).
 * - Comptes : permissions des managers et compte actif / désactivé.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->string('quality', 20)->nullable()->after('status');
            $table->string('source', 30)->nullable()->after('quality');
            $table->string('referrer', 255)->nullable()->after('source');
            $table->string('landing_page', 255)->nullable()->after('referrer');
            $table->string('source_page', 255)->nullable()->after('landing_page');
            $table->string('campaign', 120)->nullable()->after('source_page');

            $table->index('quality');
            $table->index('source');
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->json('permissions')->nullable()->after('role');
            $table->boolean('active')->default(true)->after('permissions');
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropIndex(['quality']);
            $table->dropIndex(['source']);
            $table->dropColumn(['quality', 'source', 'referrer', 'landing_page', 'source_page', 'campaign']);
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['permissions', 'active']);
        });
    }
};
