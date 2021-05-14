<?php

use Illuminate\Database\Seeder;

class ImpuestoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('impuestos')->insert([
            [
                'app_id'=>1, 'tipoimpuesto_id'=>1, 'nombre' => 'IVA', 'porcentaje'=>19, 'descripcion'=>'....'
            ],
            [
                'app_id'=>1, 'tipoimpuesto_id'=>1, 'nombre' => 'IVA 2', 'porcentaje'=>10, 'descripcion'=>'....'
            ],
            [
                'app_id'=>1, 'tipoimpuesto_id'=>1, 'nombre' => 'Ninguno', 'porcentaje'=>0, 'descripcion'=>'....'
            ],
        ]);
    }
}
