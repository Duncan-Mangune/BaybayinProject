<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
        public function run(): void
    {
        \App\Models\Lesson::create([
            'title' => 'Introduction to Baybayin',
            'content' => 'This is the first lesson on Baybayin basics.',
        ]);

        \App\Models\Lesson::create([
            'title' => 'Baybayin Vowels',
            'content' => 'Learn about the vowels in Baybayin.',
        ]);
    }

}
