<?php

namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Pablo',
            'email' => 'pablo@example.com',
            'password' => Hash::make('Hello1234!'),
            'role' => 'admin',
            'bio' => 'Ingenioso.'
        ]);

        User::create([
            'name' => 'Juan',
            'email' => 'juan@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Lógico.'
        ]);

        User::create([
            'name' => 'María',
            'email' => 'maria@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Analítica.'
        ]);

        User::create([
            'name' => 'Martín',
            'email' => 'martin@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Triunfador.'
        ]);

        User::create([
            'name' => 'Leonardo',
            'email' => 'leonardo@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Perspicaz.'
        ]);

        User::create([
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Extrovertida.'
        ]);

        User::create([
            'name' => 'Lucía',
            'email' => 'lucia@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Audaz.'
        ]);

        User::create([
            'name' => 'Carolina',
            'email' => 'carolina@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Creativa.'
        ]);

        User::create([
            'name' => 'Diego',
            'email' => 'diego@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Persistente.'
        ]);

        User::create([
            'name' => 'Sofía',
            'email' => 'sofia@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Soñadora.'
        ]);

        User::create([
            'name' => 'Mateo',
            'email' => 'mateo@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Práctico.'
        ]);

        User::create([
            'name' => 'Valentina',
            'email' => 'valentina@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Carismática.'
        ]);

        User::create([
            'name' => 'Andrés',
            'email' => 'andres@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Observador.'
        ]);

        User::create([
            'name' => 'Camila',
            'email' => 'camila@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Detallista.'
        ]);

        User::create([
            'name' => 'Francisco',
            'email' => 'francisco@example.com',
            'password' => Hash::make('Hello1234!'),
            'bio' => 'Responsable.'
        ]);
    }
}
