<?php

use Illuminate\Database\Seeder;

class MagnitudeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('magnitudes')->insert([
            [
                'app_id'=>1,
                'nombre' => 'Masa'
            ],
            [
                'app_id'=>1,
                'nombre' => 'Volumen'
            ],
            [
                'app_id'=>1,
                'nombre' => 'Longitud'
            ],
        ]);
    }
}
