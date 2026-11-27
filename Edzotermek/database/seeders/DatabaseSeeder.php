<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\Training;
use App\Models\User;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        Training::factory(3)->soldOut()->has(Registration::factory(20))->create();
        Training::factory(2)->past()->has(Registration::factory(20))->create();
        Training::factory(15)->create()->each(function (Training $t){
            $registered = 20 - $t->free_spots;
            $t->registrations()->saveMany(Registration::factory($registered)->make(['training_id' => $t->id]));
        });

    }
}
