<?php

use Illuminate\Database\Seeder;

class ResponsabilidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('responsabilidads')->insert([
            [
                'app_id'=>1, 'nombre' => 'Responsable del IVA'
            ],
            [
                'app_id'=>1, 'nombre' => 'No responsable del IVA'
            ],
            [
                'app_id'=>1, 'nombre' => 'Régimen simple de tributación'
            ],
            [
                'app_id'=>1, 'nombre' => 'No responsable del consumo'
            ],
            [
                'app_id'=>1, 'nombre' => 'Régimen especial'
            ],
        ]);
    }
}
