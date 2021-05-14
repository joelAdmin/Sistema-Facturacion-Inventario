<?php

use Illuminate\Database\Seeder;

class UnidadeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('unidades')->insert([
            [
                'magnitude_id' => 1, 'nombre' => 'Kilogramos', 'abreviacion'=>'kg'
            ],
            [
                'magnitude_id' => 2, 'nombre' => 'metros cùbicos', 'abreviacion'=>'m³'
            ],
            [
                'magnitude_id' => 3, 'nombre' => 'metros', 'abreviacion'=>'m'
            ],
        ]);
    }
}
