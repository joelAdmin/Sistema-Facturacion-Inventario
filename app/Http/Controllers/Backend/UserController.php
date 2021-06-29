<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;  
use App\User; 
use App\Models\Backend\Dato;
use App\Models\Backend\Archivo;
use App\Lib\Functions;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $roles = Role::all()->pluck('name', 'id');
        return view('backend.view.user', ['roles'=>$roles]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function listTable()
    {
        $app_id = \Auth::User()->app_id;
        $datos = User::where('app_id', $app_id)->get();
        $arreglo =array();
        foreach($datos as $dato)
        {           
            array_push($arreglo, array('id' => $dato->id, 'perfil'=> $dato->getRoleNames(), 'name' => $dato->name, 'email' => $dato->email, 'created_at'=>$dato->created_at));  	
        }
       return datatables()->of($arreglo)->make(true);
    }

    public function updatepass()
    {
        $request = Request::all();
        $id = $request['user_id'];
        $rules = [
            'pass'        => 'required|min:6',
            'reppass' => 'required|min:6|same:pass',
        ]; 
        $validator = Validator::make($request, $rules);
        $user = User::find($id);
        if ($validator->fails()) 
        {
            return Redirect::to('/login')
                ->with('valida_code_pass', true)
                    ->with('update_pass', true)
                        ->with('user', $user)
                            ->withErrors($validator->errors())
                                ->withInput(Request::except('pass'));
        }else
        {
            $user->password = \Hash::make($request['pass']);
            if($user->save())
            {
                return Redirect::to('/login')->with('message_true', 'La contraseña se actualizo correctamente.')->withInput();
            }
        }
    }

    public function store()
    {
        $request = Request::all();
        $app_id = \Auth::User()->app_id;
        $rules = [
            'email'           => 'required|unique:users',
            'name'            => 'required|unique:users',
            'password'        => 'required|min:6',
            'confirmpassword' => 'required|min:6|same:password',
            'role_id'         => 'required',
        ];
        $i=0;
        $nbr2 = Request::file('image');
        if($nbr2<>null)
        {
            $rules['image'] = 'required|image|mimes:jpeg,png|dimensions:min_width=300,min_height=200|max:5000';
        }
        $validator = Validator::make($request, $rules);
        if ($validator->fails()) 
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $user            = new User();
            $user->name      = $request['name'];
            $user->email     = $request['email'];
            $user->password  = \Hash::make($request['password']);
            $user->app_id    = $app_id;
            $user->dato_id   = $request['dato_id'];
            if($nbr2<>null)
            {
                $img = Request::file('image');
                $url = '/img/user';
                $filename       = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                $imagen         = new Archivo();
                $imagen->nombre = $filename;
                $imagen->url    = $url;
                $imagen->tipo   = 'png';
                if($imagen->save())
                {
                    $imagen_id = $imagen->id;
                    \Storage::disk('user')->put($filename,  \File::get($img)); 
                    $user->archivo_id = $imagen_id;                 
                }
            }

            if($user->save())
            {
                $user = User::find($user->id);                
                $user->assignRole($request['role_id']);
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            } 
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::all()->pluck('name', 'id');
        if(empty($user->getRoleNames()->count()))
        {
           $role_selected = new Role();
        }else
        {
            $role_selected = Role::where('name', $user->getRoleNames())->get();
        }
        return view('backend.form.editarUser', ['data'=>$user, 'roles'=>$roles, 'role_selected'=>$role_selected]);        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        $request = Request::all();
        $id = (int) $request['id'];
        $user = User::find($id);
        if(!empty($request['password']) AND isset($request['password']))
        {
            $rules = [
                'email'           => 'required|unique:users,email,'.$id.'',
                'name'            => 'required|unique:users,name,'.$id.'',
                'password'        => 'min:6',                   
                  
                'confirmpassword' => 'min:6|same:password',
                'role_id'         => 'required',
            ];
        }else
        {
            $rules = [
                'email'           => 'required|unique:users,email,'.$id.'',
                'name'            => 'required|unique:users,name,'.$id.'',
                'role_id'         => 'required',
            ];
        }

        $nbr2 = Request::file('image');
        if($nbr2<>null)
        {
            $rules['image'] = 'required|image|mimes:jpeg,png|dimensions:min_width=300,min_height=200|max:5000';
        }
        
        $validator = Validator::make($request, $rules);
        if ($validator->fails()) 
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            $user->name    = $request['name'];
            $user->email   = $request['email'];
            if(!empty($request['password']))
            {
                $user->password = \Hash::make($request['password']);
            }

            if($nbr2<>null)
            {   
                $img = Request::file('image');
                if (!is_null($user->archivo))
                {
                    $filename = $user->archivo->nombre;
                    \Storage::disk('user')->put($filename,  \File::get($img)); //remplazar la img actual
                }else
                {
                    $url = '/img/user';
                    $filename       = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                    $imagen         = new Archivo();
                    $imagen->nombre = $filename;
                    $imagen->url    = $url;
                    $imagen->tipo   = 'png';
                    if($imagen->save())
                    {
                        $imagen_id = $imagen->id;
                        \Storage::disk('user')->put($filename,  \File::get($img)); 
                        $user->archivo_id = $imagen_id;                 
                    }
                }                                 
            }

            if($user->save())
            {
                if(empty($user->getRoleNames()->count()))
                {
                     $user->assignRole($request['role_id']);
                }else
                {
                    $role = Role::where('name', $user->getRoleNames())->get();
                    $user->removeRole($role->first()->id);
                    $user->assignRole($request['role_id']);
                }
                return response()->json(['success' => true, 'message' => trans('message_success')]);
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
