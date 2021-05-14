<?php

use Illuminate\Database\Seeder;

class PersonaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('personas')->insert([
            [
                'app_id'=>1, 'nombre' => 'Persona jurídica'
            ],
            [
                'app_id'=>1, 'nombre' => 'Persona natural'
            ],
            [
                'app_id'=>1, 'nombre' => 'Otro tipo de obligado'
            ]
        ]);
    }
}
