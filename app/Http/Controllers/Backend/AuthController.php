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

class AuthController extends Controller
{
    public function login()
	{
        // we get the data the form (obtenemos los datos del formulario)
        $inputs = Request::all();
        //dd($inputs);
		$data = [
			 'email'     => $inputs['user'],
			//  'empresa'     => Input::get('empresa'),
		     'password' => $inputs['passwd']
		];
		
        $rules = 
        [
            'user'   => 'required|min:4|max:20|email',
            'passwd' => 'required',
		];
        $Validator = Validator::make($inputs, $rules);
		if ($Validator->fails()) 
		{
			return Redirect::to('/login')->withErrors($Validator->errors())->withInput(Request::except('passwd'));
		}else
		{	
			if(Auth::attempt($data))
			{
				/***if our data is correct will show the page home 
                        (Si nuestros datos son correctos mostramos la página de inicio)***/
				return Redirect::intended('/index');
			}else
			{
				/***if the data is not the correct, will return to login and we show an error 
		   		(Si los datos no son los correctos volvemos al login y mostramos un error)***/
                 return Redirect::to('/login')->with('get_error', trans('form.error_login'))->withInput();
                // return Redirect::to('/login')->withErrors($Validator->errors())->withInput(Request::except('passwd'))->withInput(Request::except('user'));
		 		// return Redirect::to('/')->with('mensaje_error', 'error')->withInput();
			}
		}	
    }
    
    public function logout()
    {
        // we closed the session (Cerramos la sesión)
		Auth::logout();
		// elimino datos de la session
		Request::session()->flush();
        /*** we returned to login and showed a message indicating was closed the session
         (Volvemos al login y mostramos un mensaje indicando que se cerró la sesión)***/
        return Redirect::to('/login');
    }
}
