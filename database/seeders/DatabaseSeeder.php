<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\UserFactory;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call([
        //     RoleSeeder::class,
        // ]);
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $password = '12345678';

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@dev.com',
            'role' => 'admin',
            'password' => $password

        ]);
        User::factory()->create([
            'name' => 'treasurer',
            'email' => 'treasurer@dev.com',
            'role' => 'treasurer',
            'password' => $password

        ]);
        User::factory()->create([
            'name' => 'Ilham Athallah',
            'email' => 'student@dev.com',
            'role' => 'student',
            'password' => $password

        ]);

        // $admin->assignRole('admin');

        // $treasurer = User::factory()->create([
        //     'name' => 'treasurer',
        //     'email' => 'treasurer@dev.com',
        //     'password' => $password

        // ]);

        // $treasurer->assignRole('treasurer');

        // $student = User::factory()->create([
        //     'name' => 'siswa 1',
        //     'email' => 'student@gmail.com',
        //     'password' => $password
        // ]);

        // $student->assignRole('student');
    }
}
