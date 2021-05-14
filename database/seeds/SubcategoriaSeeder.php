<?php

use Illuminate\Database\Seeder;

class SubcategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('subcategorias')->insert([
            [
                'categoria_id' => 8, 'nombre'=>'teclado'
            ],
            [
                'categoria_id' => 8, 'nombre'=>'memorias'
            ],
            [
                'categoria_id' => 8, 'nombre'=>'cpu'
            ],
        ]);
    }
}
