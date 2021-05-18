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
use App\Lib\Functions;

class AuthController extends Controller
{

	public function validatesms()
	{
		$request = Request::all();
		$rules = ['codigo'   => 'required'];
		$Validator = Validator::make($request, $rules);
		
		if($Validator->fails()) 
		{
			$app = App::where('id', $request['id'])->first();
			$user = User::find($request['user_id']);
			return Redirect::to('/login')
				->with('validator_sms', true)
					->with('app', $app)
						->with('user', $user)
							->withErrors($Validator->errors())
								->withInput(Request::except('passwd'));
		}else
		{	
			$app = App::where('sms', $request['codigo'])->where('id', $request['id'])->first();		
			if(!empty($app))
			{
				$user = User::find($request['user_id']);
				$app->smsstatus = 1;
				if($app->save())
				{
					return Redirect::to('/login')->with('message_true', 'Cuenta activada correctamente.')->withInput();
				}else
				{
					return Redirect::to('/login')
						->with('validator_sms', true)
							->with('app', $app)
								->with('user', $user)
									->with('validator_sms_get', 'El se produjo un problema, por favor intente nuevamente.')
										->withErrors($Validator->errors())
											->withInput(Request::except('passwd'));
				}				
			}else
			{
				$app = App::where('id', $request['id'])->first();
				$user = User::find($request['user_id']);
				return Redirect::to('/login')
						->with('validator_sms', true)
							->with('app', $app)
								->with('user', $user)
									->with('validator_sms_get', 'El codigo no valido, intente nuevamente.')
										->withErrors($Validator->errors())
											->withInput(Request::except('passwd'));
			}
		}
	}

	public function validatesmsajax($app_id, $user_id)
	{
		$app = App::find($app_id);
		if(!empty($app))
		{
			$user = User::find($user_id);
			if(!empty($user))
			{
				return Redirect::to('/login')
						->with('validator_sms', true)
							->with('app', $app)
								->with('user', $user)
									->withInput();
			}else
			{
				return abort(500);
			}
		}else
		{
			return abort(500);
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
				return Redirect::to('/login')
					->with('validator_sms', 'Se necesita validar usuario.')
						->with('app', $app)
							->with('user', $user)
								->withInput();
			}

			/** si es tipo 1 es version de 15 dias*/
			if($app->tipo==1 && $app->status==0)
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

    public function resendcode()
    {
    	$request = Request::all();
    	$code = rand(0,100000);
    	$app = App::find($request['id']);
    	$app->sms = $code;
    	$email = 'joelalexanderlamacastillo@gmail.com';
    	if($app->save())
    	{
    		//$validate_email = Functions::sendMessageEmail('user', $code, $email);
    		$validate_email = true;
    		if($validate_email == true)
    		{
    			return response()->json(['success' => true, 'message' => 'se ha enviado un correo con el nuevo código, para validar la cuenta, gracias.']);
    		}else
    		{
    			return response()->json(['fail' => true, 'message' => 'El se produjo un problema, por favor intente nuevamente.']);
    		}
    	}else
    	{
    		return response()->json(['fail' => true, 'message' => 'El se produjo un problema, por favor intente nuevamente.']);
    	}
    }
    
    public function logout()
    {
		Auth::logout();
		Request::session()->flush();
        return Redirect::to('/login');
    }
}
