<?php

namespace Database\Seeders;

// use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Crear 20 posts con usuarios aleatorios (el factory maneja la relación)
        Post::factory(2000)->create();

    }
}
