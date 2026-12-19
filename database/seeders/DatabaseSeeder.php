<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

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
            'name'     => 'Admin',
            'email'    => 'admin@example.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);
    
        $categories = [
            'Laptop',
            'PC Rakitan & Desktop',
            'Monitor',
            'Processor (CPU)',
            'Motherboard',
            'RAM',
            'Storage (SSD & HDD)',
            'VGA Card',
            'Power Supply',
            'Casing',
            'Keyboard & Mouse',
            'Printer & Scanner',
            'Jaringan (Router & WiFi)',
            'Aksesoris & Kabel',
        ];
    
        foreach ($categories as $name) {
            Category::create(['name' => $name, 'slug' => Str::slug($name)]);
        }
    }
}
