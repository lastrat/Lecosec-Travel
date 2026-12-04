<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Offres de voyage LECOSEC (relançable sans doublon).
        $this->call(OfferSeeder::class);
        $this->call(PostSeeder::class);
        $this->call(FaqSeeder::class);
    }
}
