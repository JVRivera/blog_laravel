<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\POst;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Storage::deleteDirectory('posts');
        Storage::makeDirectory('posts');

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Vinicio Rivera',
            'email' => 'vinicio1.rivera1@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        Category::factory(10)->create();
        Post::factory(100)->create();

        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class
        ]);
    }
}
