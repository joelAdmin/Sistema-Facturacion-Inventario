<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Redirect;
//use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use App\User;
use App\Models\Backend\App;

class AuthController extends Controller
{

	public function validatesms()
	{
		$inputs = Request::all();
		$rules = ['codigo'   => 'required'];
		$Validator = Validator::make($inputs, $rules);
		if($Validator->fails()) 
		{
			return Redirect::to('/login')->with('validator_sms', true)->withErrors($Validator->errors())->withInput(Request::except('passwd'));
		}else
		{
			$app = App::where('sms', $inputs['codigo'])->first();
			if(!empty($app))
			{
				$app->smsstatus = 1;
				if($app->save())
				{
					return Redirect::to('/login')->with('message_true', 'Cuenta activada correctamente.')->withInput();
				}else
				{
					return Redirect::to('/login')
						->with('validator_sms', true)
							->with('validator_sms_get', 'El se produjo un problema, por favor intente nuevamente.')
								->withErrors($Validator->errors())
									->withInput(Request::except('passwd'));
				}				
			}else
			{
				return Redirect::to('/login')
						->with('validator_sms', true)
							->with('validator_sms_get', 'El codigo no valido, intente nuevamente.')
								->withErrors($Validator->errors())
									->withInput(Request::except('passwd'));
			}
		}
	}

    public function login()
	{
        $inputs = Request::all();
		$data = [
			'email'    => $inputs['user'],
		    'password' => $inputs['passwd']
		];
		
        $rules = 
        [
            'user'   => 'required|min:4|max:50|email',
            'passwd' => 'required',
		];

		$user = User::where('email', $inputs['user'])->first();
		if(!empty($user))
		{	
			$app = App::find($user->app_id);		
			if($app->smsstatus==0)
			{
				return Redirect::to('/login')->with('validator_sms', 'Se necesita validar usuario.')->withInput();
			}

			if($app->status==0)
			{
				return Redirect::to('/login')->with('get_error', 'Su periodo de prueba a finalizado, sistema bloqueado o inactivo.')->withInput();
			}

		    $Validator = Validator::make($inputs, $rules);
			if ($Validator->fails()) 
			{
				return Redirect::to('/login')->withErrors($Validator->errors())->withInput(Request::except('passwd'));
			}else
			{	
				if(Auth::attempt($data))
				{
					return Redirect::intended('/index');
				}else
				{
		            return Redirect::to('/login')->with('get_error', trans('form.error_login'))->withInput();
				}
			}				
		}else
		{
			return Redirect::to('/login')->with('get_error', 'Usuario no existe.')->withInput();
		}
    }
    
    public function logout()
    {
		Auth::logout();
		Request::session()->flush();
        return Redirect::to('/login');
    }
}
