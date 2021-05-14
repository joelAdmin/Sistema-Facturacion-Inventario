<?php

use Illuminate\Database\Seeder;

class TipoImpuestoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tipoimpuestos')->insert([
            [
                'app_id'=>1, 'nombre' => 'IVA', 'descripcion'=>'....'
            ],
            [
                'app_id'=>1, 'nombre' => 'ICO', 'descripcion'=>'....'
            ],
            [
                'app_id'=>1, 'nombre' => 'Otros', 'descripcion'=>'....'
            ],
        ]);
    }
}
