<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\User;

class PermissionController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $permissions = Permission::paginate(2);
        $role = Role::find(1);
    	return view('backend.view.permission', ['role'=>$role, 'permissions'=>$permissions, 'roles'=>$roles]);
    }

    public function listTable()
    {
        $id = Request::get('role_id');
        $permissions = Permission::all();
        $role = Role::find($id);
       
        $arreglo =array();
        foreach($permissions as $dato)
        {
            $checked = $role->permissions->find($dato->id);
            if(!empty($checked))
            {
                $checked = true;
            }else
            {
                $checked = false;
            }
            array_push($arreglo, array(
                'id' => $dato->id, 
                    'permission'=>$dato->name, 
                        'checked'=> $checked,
                            'role'=>$role,
                                'descripcion'=> $dato->descripcion));
        }
        return datatables()->of($arreglo)->make(true);
    }

    public function page403()
    {
        return view('backend.view.403');
    }

    public function pageLicencia()
    {
        if(Request::ajax())
        {
            return view('backend.view.licencia');
        }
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

    public function addPermission($id)
    { 
        $role = Role::find($id);
        $permisos = Permission::all();
        $arreglo = array();    
        $search = null;
        
        foreach($permisos as $permiso)
        { 
            $search = $role->permissions->find($permiso->id);
            if($search === null)
            {
               $arreglo[$permiso->id] =  $permiso->name;
            }
        }
        return view('backend.view.add_permission', ['permissions' => $arreglo, 'role_id' => $role->id]);
    }

    public function removePermission($role_id, $permission_id)
    {
    	if(Request::ajax()) {
    		$permission = \DB::table('role_has_permissions')->where('permission_id', '=', $permission_id)->where('role_id', '=', $role_id);
            $permission->delete();
            //Reset cached roles and permissions
            app()['cache']->forget('spatie.permission.cache');
    		//return array('success' => true, 'message' => trans('message.remove_permission'), 'id' => $role_id.'-'.$permission_id);
    		//return array('success' => true, 'message' => trans('message.remove_permission'), 'id' => $role_id.'-'.$permission_id);
    	}
    }

    public function viewPermission($id)
    {
        $permission = Permission::find($id);
        return view('backend.view.view_permission', ['permission' => $permission]);
    }

    public function addPermissionStore()
    {
        $request = Request::all();
        $rules   = [
            'permission_id'     => 'required'
        ];

        $validator = Validator::make($request, $rules);
        if($validator->fails()) 
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]); 
        }else
        {
            $role = Role::find($request['role_id']);
            foreach($request['permission_id'] as $item)
            {
                //Reset cached roles and permissions
               app()['cache']->forget('spatie.permission.cache');
               $permission = Permission::find($item);
                $role->givePermissionTo($permission->name);
                if ($role->hasPermissionTo($permission->name)) 
                {
                    $role_id = $role->id;
                    $permission_id = $permission->id;
                    //return response()->json(['success' => true, 'message' => trans('message_success'), 'role_id' => $role->id, 'permission_id' => $permission->id]);
                }
            }
            return response()->json(['success' => true, 'message' => trans('message_success'), 'role_id' => $role->id, 'permission_id' => $permission->id]);
        }
        //n view('dashboard.app.view.add_permission');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        $request = Request::all();
        $rules   = [
            'role_id'     => 'required',
            'name'        => 'required|unique:permissions',
            'descripcion' => 'required',
        ];

        $validator = Validator::make($request, $rules);
        if($validator->fails()) 
        {
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]); 
        }else
        {
            $role = Role::find($request['role_id']);
            if (Permission::create(['name'=>$request['name'], 'descripcion'=>$request['descripcion']])) 
            {
                //Reset cached roles and permissions
                app()['cache']->forget('spatie.permission.cache');
                $role->givePermissionTo($request['name']);
                if ($role->hasPermissionTo($request['name'])) 
                {
                    return response()->json(['success' => true, 'message' => trans('message_success')]);
                }
            }
        }
    }

    public function shows()
    {
        $permissions = Permission::paginate();
        //$roles = \DB::table('roles as r')->leftjoin('role_has_permissions as r_p', 'r.id','=', 'r_p.role_id')->paginate();
        $roles = Role::paginate();
        if ($permissions->count()>0)
    	{
    		return view('backend.table.permission', ['permi' => $permissions, 'datos' => $roles]);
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
        //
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
        $valor = Request::get('valor');
        $role_id = Request::get('role_id');
        $permission_id = Request::get('permission_id');
        $role = Role::find($role_id);
        $permission = Permission::find($permission_id);
        if($valor==1)
        {
            $permission = \DB::table('role_has_permissions')->where('permission_id', $permission_id)->where('role_id', $role_id);
            $permission->delete();
            //Reset cached roles and permissions
            app()['cache']->forget('spatie.permission.cache');
            return response()->json(['success' => true, 'message' => 'ELIMINAR:'.$role_id.'/'.$permission_id.'/'.$valor]);
        }else
        {
            app()['cache']->forget('spatie.permission.cache');
            $role->givePermissionTo($permission->name);
            if ($role->hasPermissionTo($permission->name)) 
            {
                return response()->json(['success' => true, 'message' => 'AGREGAR:'.$role_id.'/'.$permission_id.'/'.$valor]);
            }else
            {
                return response()->json(['error' => true, 'message' => 'errorrrrr']);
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
