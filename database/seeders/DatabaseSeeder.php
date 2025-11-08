<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::updateOrCreate(['name' => 'Mesero']);
        Role::updateOrCreate(['name' => 'Cocina']);
        Role::updateOrCreate(['name' => 'Admin']);

        $user = User::find(1);
        $user->assignRole('Admin');
    }
}
