<?php

namespace Database\Seeders;

use App\Models\Topic;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $topics = collect(['Git', 'Laravel', 'Blade', 'Database', 'Setup'])
            ->map(fn ($name) => Topic::create(['name' => $name]));

        Ticket::factory(8)->create(fn () => ['topic_id' => $topics->random()->id]);
    }
}