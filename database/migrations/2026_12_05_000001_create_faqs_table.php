<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            // Textes bilingues : {"fr": {"question", "answer", "keywords"}, "en": {...}}
            $table->json('content');
            $table->string('action', 40)->nullable(); // bouton proposé par l'assistant (voir App\Models\Faq::ACTIONS)
            $table->boolean('on_home')->default(false);
            $table->boolean('published')->default(true);
            $table->unsignedSmallInteger('sort')->default(100);
            $table->timestamps();

            $table->index(['published', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
