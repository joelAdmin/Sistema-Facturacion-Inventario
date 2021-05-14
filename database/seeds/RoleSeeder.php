<?php

use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('roles')->insert([
            ['name' => 'Manager', 'guard_name' => 'web', 'descripcion' => '...'],
            ['name' => 'Administrador', 'guard_name' => 'web', 'descripcion' => '...'],
            ['name' => 'Supervisor', 'guard_name' => 'web', 'descripcion' => '...'],
            ['name' => 'Usuario', 'guard_name' => 'web', 'descripcion' => '...']
        ]);
    }
}
