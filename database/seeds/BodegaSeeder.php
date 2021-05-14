<?php

use Illuminate\Database\Seeder;

class BodegaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('bodegas')->insert([
            [
              'app_id'=>1,  'nombre' => 'CENTRAL', 'codigo' => '00001', 'descripcion'=> 'Bodega principal donde son almacenados los productos por primera vez cuando no se especifica una bodega.'
            ]
        ]);
    }
}
