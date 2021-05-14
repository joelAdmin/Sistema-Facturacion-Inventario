<?php

use Illuminate\Database\Seeder;

class MonedaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('monedas')->insert([
            [
                'app_id'=>1, 'abreviacion'=>'COP', 'icono'=>'$',  'nombre' => 'Pesos colombianos'
            ],
            [
                'app_id'=>1, 'abreviacion'=>'USD', 'icono'=>'$',  'nombre' => 'United States Dollar'
            ],
            [
                'app_id'=>1, 'abreviacion'=>'UYU', 'icono'=>'$',  'nombre' => 'Peso Uruguayo'
            ],
        ]);
    }
}
