<?php

use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('permissions')->insert([
            ['name' => 'usuarios', 'guard_name' => 'web', 'descripcion' => 'Permiso para el bloque CRUD de datos usuario'],
            ['name' => 'gastos', 'guard_name' => 'web', 'descripcion' => 'Permiso para el modulo CRUD gasto.'],
            ['name' => 'ingresos', 'guard_name' => 'web', 'descripcion' => 'Permiso para el modulo CRUD ingreso.'],
        ]);
    }
}
