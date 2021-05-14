<?php

use Illuminate\Database\Seeder;

class PaisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('paiss')->insert([
            [
                'nombre' => 'Colombia',
            ],
            [
                'nombre' => 'Venezuela',
            ],
            [
                'nombre' => 'Ecuador',
            ],
            [
                'nombre' => 'Peru',
            ]
        ]);
    }
}
