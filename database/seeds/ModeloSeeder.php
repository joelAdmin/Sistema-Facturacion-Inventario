<?php

use Illuminate\Database\Seeder;

class ModeloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('modelos')->insert([
            [
                'marca_id'=>1, 'nombre' => 'HP EliteBook Notebook PCs 1.'
            ],
            [
                'marca_id'=>1, 'nombre' => 'HP Home Notebook PCs 8.'
            ],
            [
                'marca_id'=>1, 'nombre' => 'HP ProBook Notebook PCs 4.'
            ],
        ]);
    }
}
