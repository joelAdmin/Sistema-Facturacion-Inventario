<?php

use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sizes')->insert([
            [
                'nombre' => 'Pequeño'
            ],
            [
                'nombre' => 'Mediano'
            ],
            [
                'nombre' => 'Grande'
            ],
        ]);
    }
}
