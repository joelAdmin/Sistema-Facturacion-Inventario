<?php

use Illuminate\Database\Seeder;

class AmbitoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('ambitos')->insert([
            ['nombre' => 'Local'],
            ['nombre' => 'Regional'],
            ['nombre' => 'Nacional'],
            ['nombre' => 'Internacional'],
        ]);
    }
}
