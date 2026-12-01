<?php

namespace Database\Seeders;

use App\Models\StoryCategory;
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
        $this->call([
            UserSeeder::class,
        ]);

        foreach (['Academic', 'Emotional', 'Social', 'Family'] as $name) {
            StoryCategory::firstOrCreate(['name' => $name]);
        }
    }
}
