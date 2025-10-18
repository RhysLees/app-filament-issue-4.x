<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@filamentphp.com',
        ]);

        // For each user related all other users
        $users = User::all();
        foreach ($users as $user) {
            $relatedUsers = User::where('id', '!=', $user->id)->get();
            $user->relatedUsers()->attach($relatedUsers);
        }
        
    }
}
