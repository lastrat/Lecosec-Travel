<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 30)->default('sejour'); // sejour | circuit | visa | vols
            // Textes bilingues : {"fr": {...}, "en": {...}} — voir App\Models\Offer::FIELDS
            $table->json('content');
            $table->string('image')->nullable();
            $table->unsignedInteger('price_from')->nullable(); // en FCFA, pour le tri et l'affichage « À partir de »
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            // Après cette date, l'offre disparaît automatiquement du site.
            $table->date('available_until')->nullable();
            $table->boolean('published')->default(true);
            $table->unsignedSmallInteger('sort')->default(100);
            $table->timestamps();

            $table->index(['published', 'available_until']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
