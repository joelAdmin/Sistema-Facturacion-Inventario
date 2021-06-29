<?php
namespace App\Services;
use App\Models\Backend\SocialGoogleAccount;
use Laravel\Socialite\Contracts\User as ProviderUser;

use App\Models\Backend\App;
use App\Models\Backend\Tipoimpuesto;
use App\Models\Backend\Impuesto;
use App\Models\Backend\Categoria;
use App\Models\Backend\Bodega;
use App\Models\Backend\Moneda;
use App\Models\Backend\Documento;
use App\Models\Backend\Tipoventa;
use App\Models\Backend\Tipocompra;
use App\Models\Backend\Magnitude;
use App\Models\Backend\Marca;
use App\Models\Backend\Responsabilidad;
use App\Models\Backend\Persona;
use App\Models\Backend\Tipopago;
use App\Models\Backend\Tipoplazo;
use App\Models\Backend\Archivo;
use App\Lib\Functions;
use App\User;

class SocialFacebookAccountService
{
    public function createOrGetUser(ProviderUser $providerUser)
    {
        $account = SocialGoogleAccount::whereProvider('google')
                        ->whereProviderUserId($providerUser->getId())
                            ->first();
        if ($account) 
        {
            return $account->user;
        } else 
        {
            $account = new SocialGoogleAccount([
                'provider_user_id' => $providerUser->getId(),
                    'provider' => 'facebook'
            ]);
            //quede aqui en el registro del usuario
            //dd($providerUser);
            $user = User::whereEmail($providerUser->getEmail())->first();
            if (!$user) 
            {
                $name     = $providerUser->getEmail();
                $email    = $providerUser->getEmail();
                $password = \Hash::make('prueba');
                $code     = rand(0,100000);
                
                /**registrar app***/
                $app = new App();
                $app->codigo = rand(1000, 99999);
                $app->nombre = 'Invitado - '.$name;
                $app->descripcion = 'Cuenta creada desde la web en tipo prueba.';
                $app->sms = $code;
                $app->status = true;
                $app->fechafin = Functions::getSumarDia();
                
                $user = new User();
                if($app->save())
                {
                    /*$user = User::create([
                        'email' => $email,
                            'name' => $name,
                                'password' =>  $password,
                                    'app_id'=> $app->id,
                    ]);*/
                    $url = '';                   
                    $imagen         = new Archivo();
                    $imagen->nombre = $providerUser->avatar;
                    $imagen->url    = $url;
                    $imagen->tipo   = 'png';

                    if($imagen->save())
                    {
                        $imagen_id = $imagen->id;
                        $user->name = $name;
                        $user->email = $email;
                        $user->password = $password;
                        $user->app_id   = $app->id;
                        $user->archivo_id = $imagen_id; 
                        $user->status = true;                
                    }

                    if($user->save())
                    {
                            /**tipo de impuesto**/
                            $tipoimpuesto = new Tipoimpuesto();
                            $tipoimpuesto->app_id = $app->id;
                            $tipoimpuesto->nombre = 'IVA';
                            $tipoimpuesto->descripcion = '.....';
                            if($tipoimpuesto->save())
                            {
                                /** impuestos**/
                                $impuesto = new Impuesto();
                                $impuesto->app_id = $app->id;
                                $impuesto->tipoimpuesto_id = $tipoimpuesto->id;
                                $impuesto->nombre = 'IVA';
                                $impuesto->porcentaje = 19.00;
                                $impuesto->descripcion = ".........";
                                $impuesto->save();
                            }

                            $tipoimpuesto = new Tipoimpuesto();
                            $tipoimpuesto->app_id = $app->id;
                            $tipoimpuesto->nombre = 'OTROS';
                            $tipoimpuesto->descripcion = '.....';                        
                            if($tipoimpuesto->save())
                            {
                                /** impuestos**/
                                $impuesto = new Impuesto();
                                $impuesto->app_id = $app->id;
                                $impuesto->tipoimpuesto_id = $tipoimpuesto->id;
                                $impuesto->nombre = 'OTROS';
                                $impuesto->porcentaje = 0.00;
                                $impuesto->descripcion = ".........";
                                $impuesto->save();
                            }
                            /**CATEGORIA **/
                            $categoria = new Categoria();
                            $categoria->modulo_id = 2;
                            //$categoria->archovo_id = '';
                            $categoria->app_id = $app->id;
                            $categoria->nombre = 'computación';
                            $categoria->descripcion = '......';
                            $categoria->save();

                            $categoria = new Categoria();
                            $categoria->modulo_id = 2;
                            //$categoria->archovo_id = '';
                            $categoria->app_id = $app->id;
                            $categoria->nombre = 'Hogar';
                            $categoria->descripcion = '......';
                            $categoria->save();

                            /**BODEGA **/
                            $bodega = new Bodega();
                            $bodega->app_id = $app->id;
                            $bodega->nombre = 'PRINCIPAL';
                            $bodega->codigo = rand(1000, 99999);
                            $bodega->descripcion = 'Bodega principal donde son almacenados los productos por primera vez cuando no se especifica una bodega.';
                            if($bodega->save())
                            {
                                /**MONEDA **/
                                $moneda = new Moneda();
                                $moneda->app_id = $app->id;
                                $moneda->nombre = 'United States Dollar';
                                $moneda->abreviacion = 'USD';
                                $moneda->icono = '$';
                                $moneda->descripcion = '....';
                                $moneda->save();

                                $moneda = new Moneda();
                                $moneda->app_id = $app->id;
                                $moneda->nombre = 'Pesos colombianos';
                                $moneda->abreviacion = 'COP';
                                $moneda->icono = '$';
                                $moneda->descripcion = '....';
                                $moneda->save();

                                $tipoventa = new Tipoventa();
                                $tipoventa->app_id = $app->id;
                                $tipoventa->nombre = 'web';
                                $tipoventa->descripcion = '.....';
                                if($tipoventa->save())
                                {
                                    /** tipo de compra **/
                                    $tipocompra = new Tipocompra();
                                    $tipocompra->app_id = $app->id;
                                    $tipocompra->nombre = 'web';
                                    $tipocompra->descripcion = '.....';
                                    if($tipocompra->save())
                                    {
                                        /** Documentos **/
                                        $documento = new Documento();
                                        $documento->app_id = $app->id;
                                        $documento->nombre = 'Cédula de Ciudadanía';
                                        $documento->abreviacion = 'CC';
                                        $documento->save();

                                        $documento = new Documento();
                                        $documento->app_id = $app->id;
                                        $documento->nombre = 'Cédula de Extranjería';
                                        $documento->abreviacion = 'CE';
                                        $documento->save();


                                        $documento = new Documento();
                                        $documento->app_id = $app->id;
                                        $documento->nombre = 'Tarjeta de Identidad';
                                        $documento->abreviacion = 'TI';
                                        $documento->save();

                                        $documento = new Documento();
                                        $documento->app_id = $app->id;
                                        $documento->nombre = 'NIT';
                                        $documento->abreviacion = 'NIT';
                                        $documento->save();

                                        $documento = new Documento();
                                        $documento->app_id = $app->id;
                                        $documento->nombre = 'Pasaporte';
                                        $documento->abreviacion = 'PP';
                                        $documento->save();

                                        /** Magnitude **/
                                        $magnitude = new Magnitude();
                                        $magnitude->app_id = $app->id;
                                        $magnitude->nombre = 'Masa';
                                        $magnitude->descripcion = '.....';
                                        $magnitude->save();

                                        $magnitude = new Magnitude();
                                        $magnitude->app_id = $app->id;
                                        $magnitude->nombre = 'Volumen';
                                        $magnitude->descripcion = '.....';
                                        $magnitude->save();

                                        $magnitude = new Magnitude();
                                        $magnitude->app_id = $app->id;
                                        $magnitude->nombre = 'Longitud';
                                        $magnitude->descripcion = '.....';
                                        $magnitude->save();

                                        /*** marcas **/
                                        $marca = new Marca();
                                        $marca->app_id = $app->id;
                                        $marca->nombre = 'HP';
                                        $marca->descripcion = '....';
                                        $marca->save();

                                        $marca = new Marca();
                                        $marca->app_id = $app->id;
                                        $marca->nombre = 'LG';
                                        $marca->descripcion = '....';
                                        $marca->save();

                                        /** personas **/
                                        $persona = new Persona();
                                        $persona->app_id = $app->id;
                                        $persona->nombre = 'Persona jurídica';
                                        $persona->descripcion = '....';
                                        $persona->save();

                                        $persona = new Persona();
                                        $persona->app_id = $app->id;
                                        $persona->nombre = 'Persona natural';
                                        $persona->descripcion = '....';
                                        $persona->save();

                                        $persona = new Persona();
                                        $persona->app_id = $app->id;
                                        $persona->nombre = 'Otro tipo de obligado';
                                        $persona->descripcion = '....';
                                        $persona->save();

                                        /** responsabilidades **/
                                        $responsabilidad = new Responsabilidad();
                                        $responsabilidad->app_id = $app->id;
                                        $responsabilidad->nombre = 'Responsable del IVA';
                                        $responsabilidad->descripcion = '....';
                                        $responsabilidad->save();

                                        $responsabilidad = new Responsabilidad();
                                        $responsabilidad->app_id = $app->id;
                                        $responsabilidad->nombre = 'No responsable del IVA';
                                        $responsabilidad->descripcion = '....';
                                        $responsabilidad->save();

                                        $responsabilidad = new Responsabilidad();
                                        $responsabilidad->app_id = $app->id;
                                        $responsabilidad->nombre = 'Régimen simple de tributación';
                                        $responsabilidad->descripcion = '....';
                                        $responsabilidad->save();

                                        $responsabilidad = new Responsabilidad();
                                        $responsabilidad->app_id = $app->id;
                                        $responsabilidad->nombre = 'No responsable del consumo';
                                        $responsabilidad->descripcion = '....';
                                        $responsabilidad->save();

                                        $responsabilidad = new Responsabilidad();
                                        $responsabilidad->app_id = $app->id;
                                        $responsabilidad->nombre = 'Régimen especial';
                                        $responsabilidad->descripcion = '....';
                                        $responsabilidad->save();

                                        /** tipo pago **/
                                        $tipopago = new Tipopago();
                                        $tipopago->app_id = $app->id;
                                        $tipopago->nombre = 'Efectivo';
                                        $tipopago->descripcion = '....';
                                        $tipopago->save();

                                        $tipopago = new Tipopago();
                                        $tipopago->app_id = $app->id;
                                        $tipopago->nombre = 'Tarjeta Bancaria';
                                        $tipopago->descripcion = '....';
                                        $tipopago->save();

                                        $tipopago = new Tipopago();
                                        $tipopago->app_id = $app->id;
                                        $tipopago->nombre = 'Transferencia Bancaria';
                                        $tipopago->descripcion = '....';
                                        $tipopago->save();

                                        $tipopago = new Tipopago();
                                        $tipopago->app_id = $app->id;
                                        $tipopago->nombre = 'Domiciliación Bancaria';
                                        $tipopago->descripcion = '....';
                                        $tipopago->save();

                                        /** tipo de plazo **/
                                        $tipoplazo = new Tipoplazo();
                                        $tipoplazo->app_id = $app->id;
                                        $tipoplazo->code = 1;
                                        $tipoplazo->nombre = 'De contado';
                                        $tipoplazo->descripcion = '....';
                                        $tipoplazo->save();

                                        $tipoplazo = new Tipoplazo();
                                        $tipoplazo->app_id = $app->id;
                                        $tipoplazo->code = 2;
                                        $tipoplazo->nombre = '8 dias';
                                        $tipoplazo->descripcion = '....';
                                        $tipoplazo->save();

                                        $tipoplazo = new Tipoplazo();
                                        $tipoplazo->app_id = $app->id;
                                        $tipoplazo->code = 3;
                                        $tipoplazo->nombre = '15 dias';
                                        $tipoplazo->descripcion = '....';
                                        $tipoplazo->save();

                                        $tipoplazo = new Tipoplazo();
                                        $tipoplazo->app_id = $app->id;
                                        $tipoplazo->code = 4;
                                        $tipoplazo->nombre = '60 dias';
                                        $tipoplazo->descripcion = '....';
                                        $tipoplazo->save();

                                        $tipoplazo = new Tipoplazo();
                                        $tipoplazo->app_id = $app->id;
                                        $tipoplazo->code = 5;
                                        $tipoplazo->nombre = 'Vencimiento manual';
                                        $tipoplazo->descripcion = '....';
                                        $tipoplazo->save();

                                    }
                                }
                            }
                    }
                }
            }
            $account->user()->associate($user);
            $account->save();
            return $user;
        }
    }
}
