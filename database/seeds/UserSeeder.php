<?php

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
           [ 'app_id'=>1,
                'name'        => 'manager',
                'email'       =>'manager@gmail.com',
                'password'    => Hash::make('manager'),
                'dato_id' => 1          
            ],
        ]);
    }
}
