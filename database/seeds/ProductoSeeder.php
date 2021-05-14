<?php

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i = 1; $i <= 10; $i++) {  
            $faker = Faker::create('App\Article');
            DB::table('productos')->insert([
                    ['id'=>$i, 'app_id' => 1, 'categoria_id'=>8, 'subcategoria_id'=>2,
                        'marca_id'=>1, 'modelo_id'=>3, 'color'=>'#702222', 'size_id'=>2,
                        'nombre'=>$faker->sentence().' ITEM'.$i, 'codigo'=>'000000'.$i, 'precio'=>'519000', 'descripcion'=>$faker->sentence(),
                        'descuento'=>'80', 'valdescuento'=>NULL, 'fechavence'=>NULL,
                            'status'=>1
                    ]        
            ]);

            DB::table('archivos')->insert([
                ['id'=>$i, 'nombre' => 'img_486558778.png', 'url'=>'/img/producto', 'tipo'=>'png']        
            ]);

            DB::table('producto_archivo')->insert([
                    ['producto_id' => $i, 'archivo_id'=>$i]        
            ]);

           // if($i>100){
                DB::table('entradas')->insert([
                    ['id'=>$i, 'movimiento_id' => 4, 'app_id'=>1, 'user_id'=>1, 'descripcion'=>'Entrada realizada desde la creacion del producto.']        
                ]);

                DB::table('entradadetalles')->insert([
                    ['entrada_id' => $i, 'producto_id'=>$i, 'cantidad'=>50, 'user_id'=>1, 'descripcion'=>'Entrada realizada desde la creacion del producto.']        
                ]);

                DB::table('producto_bodega')->insert([
                    ['producto_id' => $i, 'bodega_id'=>1, 'cantidad'=>50, 'cantminima' => 5, 'cantmax' => 100, 'app_id'=>1]        
                ]);
            ///}
        }
    }
}
