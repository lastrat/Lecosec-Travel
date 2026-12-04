<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            // Textes bilingues : {"fr": {...}, "en": {...}} — voir App\Models\Post::FIELDS
            $table->json('content');
            $table->string('service', 80)->nullable(); // service lié (clé de content.services)
            $table->string('image')->nullable();
            $table->string('source_url', 1000)->nullable();
            // Date affichée ; un article daté dans le futur reste caché jusqu'à ce jour (publication programmée).
            $table->date('published_at');
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->index(['published', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
