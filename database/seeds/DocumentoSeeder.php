.<?php

use Illuminate\Database\Seeder;

class DocumentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('documentos')->insert([
            [
                'nombre' => 'Cédula de Ciudadanía',
                'abreviacion' => 'CC',
                'app_id' => 1
            ],
            [
                'nombre' => 'Cédula de Extranjería',
                'abreviacion' => 'CE',
                'app_id' => 1
            ],
            [
                'nombre' => 'Tarjeta de Identidad',
                'abreviacion' => 'TI',
                'app_id' => 1
            ],
            [
                'nombre' => 'NIT',
                'abreviacion' => 'NIT',
                'app_id' => 1
            ],
            [
                'nombre' => 'Pasaporte',
                'abreviacion' => 'PP',
                'app_id' => 1
            ],
            [
                'nombre' => 'Permiso Especial de permanencia',
                'abreviacion' => 'PEP',
                'app_id' => 1
            ],
        ]);
    }
}
