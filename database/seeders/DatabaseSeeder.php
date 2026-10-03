<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            ['name' => 'Admin', 'password' => bcrypt('password'), 'role' => 'admin', 'is_active' => true]
        );

        User::firstOrCreate(
            ['username' => 'petani1'],
            ['name' => 'Petani Satu', 'password' => bcrypt('password'), 'role' => 'petani', 'is_active' => true]
        );

        $this->call([
            DiseaseSeeder::class,
        ]);
    }
}
