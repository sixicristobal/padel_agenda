<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profesor;
use App\Models\Alumno;
use Illuminate\Support\Facades\Hash;

class UsersWithRolesSeeder extends Seeder
{
    public function run(): void
    {
        // SuperAdmin
        $superAdmin = User::firstOrCreate([
            'email' => 'admin@padelpro.com',
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('admin123'),
        ]);
        $superAdmin->assignRole('superAdmin');

        // Profesor
        $profesorUser = User::firstOrCreate([
            'email' => 'profesor@padelpro.com',
        ], [
            'name' => 'Profesor Demo',
            'password' => Hash::make('profesor123'),
        ]);
        $profesorUser->assignRole('profesor');
        $profesor = Profesor::firstOrCreate([
            'email' => 'profesor@padelpro.com',
        ], [
            'nombre' => 'Profesor Demo',
        ]);

        // Alumno
        $alumnoUser = User::firstOrCreate([
            'email' => 'alumno@padelpro.com',
        ], [
            'name' => 'Alumno Demo',
            'password' => Hash::make('alumno123'),
        ]);
        $alumnoUser->assignRole('alumno');
        $alumno = Alumno::firstOrCreate([
            'nombre' => 'Alumno Demo',
        ], [
            'id_profesor' => $profesor->id_profesor,
            'telefono' => '123456789',
            'estado' => 'Activo',
        ]);
    }
}
