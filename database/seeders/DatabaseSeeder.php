<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\models\Queue;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::factory()->create([
            'name' => 'Mimin',
            'email' => 'admin@mail.com',
        ]);

        for ($i = 1; $i <= 10; $i++) {
            Queue::create([
                'queue_number' => $i,
                'status' => $i === 1 ? 'serving' : 'waiting',
                'admin_id' => $i === 1 ? $admin->id : null,
                'called_at' => $i === 1 ? now() : null,
            ]);
        }
    }
}
