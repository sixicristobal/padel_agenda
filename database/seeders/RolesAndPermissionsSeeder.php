<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos básicos
        $permisos = [
            'ver agenda',
            'gestionar clases',
            'gestionar alumnos',
            'gestionar pagos',
            'gestionar complejos',
            'gestionar suscripciones',
            'acceso panel superadmin',
        ];
        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // Roles
        $alumno = Role::firstOrCreate(['name' => 'alumno']);
        $profesor = Role::firstOrCreate(['name' => 'profesor']);
        $superAdmin = Role::firstOrCreate(['name' => 'superAdmin']);

        // Permisos para cada rol
        $alumno->syncPermissions(['ver agenda']);
        $profesor->syncPermissions(['ver agenda', 'gestionar clases', 'gestionar alumnos', 'gestionar pagos', 'gestionar complejos']);
        $superAdmin->syncPermissions(Permission::all());
    }
}
