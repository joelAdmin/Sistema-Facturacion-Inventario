<?php

use Illuminate\Database\Seeder;

class TipoventaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tipoventas')->insert([
            [
                'app_id' => 1, 'nombre' => 'web', 'descripcion'=>'.....'
            ],
        ]);
    }
}
