<?php

use Illuminate\Database\Seeder;

class MovimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('movimientos')->insert([
            ['nombre' => 'Compras'],
            ['nombre' => 'ventas'],
            ['nombre' => 'Traslados'],
            ['nombre' => 'Otros'],
        ]);
    }
}
