<?php

use Illuminate\Database\Seeder;

class DatoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('datos')->insert([
            [
                'app_id'=>1, 'nombre' => 'Joel A',
                'app_id'=>1, 'apellido' => 'Lama Castillo',
                'app_id'=>1, 'documento_id' => 5,
                'app_id'=>1, 'documento'    => '147143451'
            ],
        ]);
    }
}
