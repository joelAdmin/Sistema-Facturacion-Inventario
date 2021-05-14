<?php

use Illuminate\Database\Seeder;

class PaisDepartamentoCiudadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('pais_departamento_ciudad')->insert([
            [
                'pais_id' => 1,
                'departamento_id' => 1,
                'ciudad_id' => 1,
            ],
            [
                'pais_id' => 1,
                'departamento_id' => 2,
                'ciudad_id' => 2,
            ],
        ]);
    }
}
