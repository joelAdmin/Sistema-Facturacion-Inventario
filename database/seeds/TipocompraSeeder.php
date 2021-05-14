<?php

use Illuminate\Database\Seeder;

class TipocompraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tipocompras')->insert([
            [
                'app_id' => 1, 'nombre' => 'web', 'descripcion'=>'.....'
            ],
        ]);
    }
}
