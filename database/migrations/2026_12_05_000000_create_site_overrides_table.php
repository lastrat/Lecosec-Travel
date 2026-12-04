<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Modifications faites depuis l'administration (textes, images, paramètres).
     * Elles remplacent les valeurs par défaut des fichiers lang/ et config/.
     */
    public function up(): void
    {
        Schema::create('site_overrides', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);          // text | image | setting
            $table->string('key', 191);          // ex. content.home.title, hero, contact.email
            $table->string('locale', 5)->default(''); // fr / en pour les textes, vide sinon
            $table->text('value')->nullable();
            $table->timestamps();

            $table->unique(['type', 'key', 'locale']);
        });

        Schema::table('service_requests', function (Blueprint $table) {
            $table->boolean('marketing_consent')->default(false)->after('message');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_overrides');

        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->dropColumn('marketing_consent');
        });
    }
};
