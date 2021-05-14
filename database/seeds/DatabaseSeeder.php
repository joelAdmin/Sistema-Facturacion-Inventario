<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //$this->call(UsersTableSeeder::class);
        $this->call(AppSeeder::class);
        $this->call(DocumentoSeeder::class);
        $this->call(DatoSeeder::class);
        $this->call(DepartamentoSeeder::class);
        $this->call(PaisSeeder::class);
        $this->call(DepartamentoSeeder::class);
        $this->call(CiudadSeeder::class);
        $this->call(PaisDepartamentoCiudadSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ModuloSeeder::class);
        $this->call(CategoriaSeeder::class);
        $this->call(AmbitoSeeder::class);
        $this->call(MagnitudeSeeder::class);
        $this->call(UnidadeSeeder::class);
        $this->call(SubcategoriaSeeder::class);
        $this->call(MarcaSeeder::class);
        $this->call(ModeloSeeder::class);
        $this->call(SizeSeeder::class);
        $this->call(BodegaSeeder::class);
        $this->call(TipoImpuestoSeeder::class);
        $this->call(ImpuestoSeeder::class);
        $this->call(MovimientoSeeder::class);
        $this->call(ProductoSeeder::class);
        $this->call(TipopagoSeeder::class);
        $this->call(TipoplazoSeeder::class);
        $this->call(TipoventaSeeder::class);
        $this->call(TipocompraSeeder::class);
        $this->call(ResponsabilidadSeeder::class);
        $this->call(MonedaSeeder::class);
        $this->call(PersonaSeeder::class);
        $this->call(PermissionSeeder::class);    
        $this->call(RoleSeeder::class);   
        $this->call(UserRoleSeeder::class);
        $this->call(RolePermissionSeeder::class);
    }
}
