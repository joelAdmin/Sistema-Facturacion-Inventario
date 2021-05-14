<?php

use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categorias')->insert([
            ['app_id'=>1, 'modulo_id'=>1, 'nombre' => 'Política'],
            ['app_id'=>1, 'modulo_id'=>1, 'nombre' => 'Religión'],
            ['app_id'=>1, 'modulo_id'=>1, 'nombre' => 'Cultura'],
            ['app_id'=>1, 'modulo_id'=>1, 'nombre' => 'Gastronomia'],
            ['app_id'=>1, 'modulo_id'=>1, 'nombre' => 'Viajes'],
            ['app_id'=>1, 'modulo_id'=>1, 'nombre' => 'Geografia'],

            ['app_id'=>1, 'modulo_id'=>2, 'nombre' => 'Electronico'],
            ['app_id'=>1, 'modulo_id'=>2, 'nombre' => 'Computación'],
            ['app_id'=>1, 'modulo_id'=>3, 'nombre' => 'Belleza'],
        ]);
    }
}
