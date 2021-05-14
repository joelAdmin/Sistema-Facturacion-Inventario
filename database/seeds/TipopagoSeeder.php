<?php

use Illuminate\Database\Seeder;

class TipopagoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tipopagos')->insert([
            [
                'nombre' => 'Efectivo',
                'app_id' => 1
            ],
            [
                'nombre' => 'Tarjeta Bancaria',
                'app_id' => 1
            ],
            [
                'nombre' => 'Transferencia Bancaria',
                'app_id' => 1
            ],
            [
                'nombre' => 'Domiciliación Bancaria',
                'app_id' => 1
            ]
        ]);
    }
}
