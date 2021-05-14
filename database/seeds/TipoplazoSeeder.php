<?php

use Illuminate\Database\Seeder;

class TipoplazoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tipoplazos')->insert([
            [
                'nombre' => 'De contado',
                'app_id' => 1,
                'code' =>1
            ],
            [
                'nombre' => '8 dias',
                'app_id' => 1,
                'code' =>2
            ],
            [
                'nombre' => '15 dias',
                'app_id' => 1,
                'code' =>3
            ],
            [
                'nombre' => '60 dias',
                'app_id' => 1,
                'code' =>4
            ],
            [
                'nombre' => 'Vencimiento manual',
                'app_id' => 1,
                'code' =>5
            ]
        ]);
    }
}
