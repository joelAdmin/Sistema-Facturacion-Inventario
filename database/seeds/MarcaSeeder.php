<?php

use Illuminate\Database\Seeder;

class MarcaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('marcas')->insert([
            [
                'app_id'=>1, 'nombre' => 'Hp'
            ],
            [
                'app_id'=>1, 'nombre' => 'Nokia'
            ],
            [
                'app_id'=>1, 'nombre' => 'LG'
            ],
        ]);
    }
}
