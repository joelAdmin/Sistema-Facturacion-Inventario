<?php

use Illuminate\Database\Seeder;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('apps')->insert([
            ['codigo' => '00001', 'nombre' => 'Master', 'descripcion' => ' cuenta master con todo activado.', 'status'=>1],
            ['codigo' => '00002', 'nombre' => 'Invitado', 'descripcion' => ' cuenta para usuarios invitados.', 'status'=>1],
        ]);
    }
}
