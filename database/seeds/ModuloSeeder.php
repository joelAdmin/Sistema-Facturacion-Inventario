<?php

use Illuminate\Database\Seeder;

class ModuloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('modulos')->insert([
            ['nombre' => 'Noticia'],
            ['nombre' => 'Producto'],
            ['nombre' => 'Unidades'],
            //['nombre' => 'Cuentas'],
        ]);
    }
}
