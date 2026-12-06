<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('photo', 1000)->nullable();
            // Textes bilingues : {"fr": {"service", "detail", "text"}, "en": {...}}
            $table->json('content');
            $table->boolean('consent')->default(false); // accord écrit du client pour la publication
            $table->boolean('on_home')->default(true);
            $table->boolean('published')->default(true);
            $table->unsignedSmallInteger('sort')->default(100);
            $table->timestamps();

            $table->index(['published', 'sort']);
        });

        // Reprise des témoignages existants (déjà publiés par l'agence sur son site).
        $fr = trans('content.testimonials', [], 'fr');
        $en = trans('content.testimonials', [], 'en');
        if (is_array($fr)) {
            foreach (array_values($fr) as $i => $item) {
                $other = is_array($en) ? (array_values($en)[$i] ?? []) : [];
                DB::table('testimonials')->insert([
                    'name' => $item['name'] ?? 'Client',
                    'content' => json_encode([
                        'fr' => ['service' => $item['service'] ?? null, 'detail' => $item['year'] ?? null, 'text' => $item['text'] ?? ''],
                        'en' => ['service' => $other['service'] ?? null, 'detail' => $other['year'] ?? null, 'text' => $other['text'] ?? null],
                    ], JSON_UNESCAPED_UNICODE),
                    'consent' => true,
                    'on_home' => true,
                    'published' => true,
                    'sort' => ($i + 1) * 10,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
