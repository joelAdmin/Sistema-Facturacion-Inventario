<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Frontend\Submenu;
use App\Models\Frontend\Menu;

class SubmenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $menu = Menu::all()->pluck('nombre', 'id');
        $submenus = Submenu::all()->pluck('nombre', 'id');
        return  view('backend.view.submenu', ['menu' => $menu, 'submenus' => $submenus]);
    }

    public function showAjax($id)
    {
		$submenu = Submenu::find($id);
		return response()->json($submenu);
        //return view('frontend.view.contenidoMenu', ['menu' => $menu]);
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
    public function store()
    {
        $position = 0;
        $menu = Menu::all();
        $submenu = Submenu::all();
        $request = Request::all();
        $rules = [
            'nombre'   => 'required',
            'get_menu' => 'required',
        ];
        if(isset($request['activo']))
        {
            $request['activo'] = 1;
        }else
        {
            $request['activo'] = 0;
        }

        if(isset($request['orden']))
        {
            $request['orden'] = 1;
        }else
        {
            $request['orden'] = 0;
        }
   
        if(isset($request['evento']))
		{
			$request['evento'] = 1;
			$rules['contenido'] ='required';
		}else
		{
			$request['evento'] = 0;
			$rules['url'] ='required';	
		}
        
        $request['menu_id'] = $request['get_menu'];

        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
             return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            if ($submenu->count()==0)  //si menu esta vacio quiere decir que es el primer registro
			{
				$id_Sub = Submenu::create($request)->id;
				if ($id_Sub) 
				{
					$query_sub = Submenu::find($id_Sub);
					$query_sub->position = 1;
					if ($query_sub->save()) 
					{
						return response()->json(['success' => true, 'message' => trans('message_success')]);
					}
				}
			}else
			{
				if ($request['orden']==0) 
				{
					
                    if(empty($request['get_submenu'])) //si esta vacio lo regitro de primero
                    {
                        //aqui consulto cada uno de los menu que sean igual o mayor al primero para actualizarlos
                        $submenu_query = Submenu::all()->where('position', '>=' , 1);
                        if ($submenu_query->count()>0) //comprobar que no venga vacio
                        {
                            foreach ($submenu_query as $value) //recorrer el query y actualizo las posiciones
                            {
                                $query_update = Submenu::find($value['id']);
                                $query_update->position = $value['position']+1;
                                $query_update->save();
                                //echo  $value['id_Men'].'=>'.$value['position_men'].'<br>';
                            }
                            $id_Sub = Submenu::create($request)->id;
                            if($id_Sub) 
                            {
                                $query_submenu = Submenu::find($id_Sub); //consulto el menu registrado
                                $query_submenu->position = 1; // y le asigno la posicion 1
                                $query_submenu->save();           //guardo
                                return response()->json(['success' => true, 'message' => trans('message_success')]);
                            }
                        }
                        //echo 'si esta vacio lo regitro de primero';
                    }else //si selecciona un submenu de a lista, como referencia para la posicion
                    {
                        $query_sub_select = Submenu::find($request['get_submenu']);
                        $submenu_query = Submenu::all()->where('position', '>=', $query_sub_select['position']);
                        if ($submenu_query->count()>0) 
                        {
                            foreach ($submenu_query as $value) 
                            {
                                $query_update = Submenu::find($value['id']);
                                $query_update->position = $value['position']+1;
                                $query_update->save();
                            } 

                            $id_Sub = Submenu::create($request)->id;
                            if($id_Sub) 
                            {
                                $query_submenu = Submenu::find($id_Sub);
                                $query_submenu->position = $query_sub_select['position'];                               
                                if( $query_submenu->save()) 
                                {
                                   return response()->json(['success' => true, 'message' => trans('message_success')]);
                                }
                            }

                        }
                    }
				}elseif ($request['orden']==1) //si posicion es igual despues dd
                {
                    if (empty($request['get_submenu'])) 
                    {
                        $submenu_query = Submenu::all()->max('position');
                        if ($submenu_query<>null) //verifico que no venga vacio
                        {
                            $position = $submenu_query+1; //le asigno la posicion ultima
                        }else
                        {
                            $position = 1; //si no asumo que es el primer registro
                        }
                        $id_Sub = Submenu::create($request)->id;
                        if ($id_Sub) 
                        {
                            $query_submenu = Submenu::find($id_Sub);
                            $query_submenu->position = $position;
                            if($query_submenu->save()) 
                            {
                                return response()->json(['success' => true, 'message' => trans('message_success')]);
                            }
                        }
                    }else
                    {
                        $query_sub_select = Submenu::find($request['get_submenu']); //consulto el submenu seleccionado
                        $submenu_query = Submenu::all()->where('position', '>', $query_sub_select['position']);
                        if ($submenu_query->count()>0)  //verificar q no venga vacio
                        {
                            foreach ($submenu_query as $value) //recorrer el query y actualizo las posiciones
                            {
                                $query_update = Submenu::find($value['id']);
                                $query_update->position = $value['position']+1;
                                $query_update->save();
                            }
                            $position = $query_sub_select['position']+1;
                        }else //si viene vacio es porq selecciono el ultimo registro
                        {
                            if ($query_sub_select['position'] == Submenu::all()->max('position')) //comprobamos de que es asi 
                            {
                                $position = $query_sub_select['position']+1;
                            }
                        }
                        $id_Sub = Submenu::create($request)->id;
                        if ($id_Sub) 
                        {
                            $query_submenu = Submenu::find($id_Sub);
                            $query_submenu->position = $position;
                            if ($query_submenu->save()) 
                            {
                                return response()->json(['success' => true, 'message' => trans('message_success')]);
                            }
                        }
                    }
                }
			}
        }
    }

     
    public function listTable()
    {
        $submenus = Submenu::all();
        $arreglo =array();
        foreach($submenus as $submenu)
        {           
            array_push($arreglo, array('id' => $submenu->id, 'menu' => $submenu->menu->nombre, 'nombre' => $submenu->nombre, 'url'=>$submenu->url, 'evento'=>$submenu->evento, 'contenido'=>$submenu->contenido, 'position' => $submenu->position));  	
        }
       return datatables()->of($arreglo)->make(true);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $submenu = Submenu::all()->where('menu_id', '=' , $id)->pluck('nombre', 'id');
        if ($submenu->count()>0) 
    	{
            return array('submenus' => json_encode($submenu));
        }else
        {
            return array('submenus' => null);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $menu = Menu::all()->pluck('nombre', 'id');
        $submenu = Submenu::find($id);
        $submenus = Submenu::all()->pluck('nombre', 'id');
        return view('backend.form.editarSubmenu', ['data' => $submenu, 'menu' => $menu, 'submenus' => $submenus]);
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
       // if (Request::ajax()) 
       // {
            $request = Request::all();
            $id = $request['id'];
            if(isset($request['activo']))
            {
                $request['activo'] = 1;
            }else
            {
                $request['activo'] = 0;
            }
    
            if(isset($request['orden']))
            {
                $request['orden'] = 1;
            }else
            {
                $request['orden'] = 0;
            }

            $rules = [
                'nombre'   => 'required',
                'get_menu' => 'required',
            ];

            if(isset($request['evento']))
            {
                $request['evento'] = 1;
                $rules['contenido'] ='required';
            }else
            {
                $request['evento'] = 0;
                $rules['url'] ='required';	
            }

            $request['menu_id'] = $request['get_menu'];
            $validator = Validator::make($request, $rules); 
            if($validator->fails()) 
            {
                return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
            }else
            {
                $submenu = Submenu::find($id);
                if(empty($request['get_submenu']) && empty($request['orden'])) // si los dos estan vacios
                {
                    $submenu->fill($request);
                    if($submenu->save()) 
                    {
                        return response()->json(['success' => true, 'message' => trans('message_success')]);
                    }
                }else
                {
                    if($request['orden'] == 1) 
                    {
                        if(empty($request['get_submenu'])) 
                        {
                            //aqui consulto cada uno de los menu que sean igual o mayor al primero para actualizarlos
                            $submenu_query = Submenu::all()->where('position', '>=' , 1);
                            if ($submenu_query->count()>0) //comprobar que no venga vacio
                            {
                                foreach ($submenu_query as $value) //recorrer el query y actualizo las posiciones
                                {
                        
                                    $query_update = Submenu::find($value['id']);
                                    $query_update->position = $value['position']+1;
                                    $query_update->save();
                                }
                                $submenu->fill($request);
                                if($submenu->save()) 
                                {
                                    //$query_menu = MenuModel::find($id); //consulto el menu registrado
                                    $submenu->position = 1; //y le asigno la posicion 1
                                    if($submenu->save()) 
                                    {
                                        return response()->json(['success' => true, 'message' => trans('message_success')]);
                                    }
                                }
                            }
                        }else
                        {
                            $query_sub_select = Submenu::find($request['get_submenu']);
                            $submenu_query = Submenu::all()->where('position', '>=' , $query_sub_select['position']);
                            if ($submenu_query->count()>0) //comprobar que no venga vacio
                            {
                                foreach ($submenu_query as $value) //recorrer el query y actualizo las posiciones
                                {
                        
                                    $query_update = Submenu::find($value['id']);
                                    $query_update->position = $value['position']+1;
                                    $query_update->save();
                                }
                                
                                $submenu->fill($request);
                                if($submenu->save()) 
                                {
                                    $submenu->position = $query_sub_select['position'];
                                    if ($submenu->save()) 
                                    {
                                        return response()->json(['success' => true, 'message' => trans('message_success')]);
                                    }
                                }
                            }
                        }
                    }elseif($request['orden']==2) //si posicion es igual despues 
                    {
                        if(empty($request['get_submenu'])) //si esta vacio lo regitro de ultimo
                        {
                            $submenu_query = Submenu::all()->max('position');
                            if($submenu_query<>null) //comprobar que no venga vacio
                            {
                                $position = $submenu_query+1; //y le asigno la posicion ultima
                            }else
                            {
                                $position = 1; //sino asumo que es el primer registro 
                            }

                            $submenu->fill($request);
                            if($submenu->save()) 
                            {
                                $submenu->position = $position;
                                if ($submenu->save()) 
                                {
                                    return response()->json(['success' => true, 'message' => trans('message_success')]);
                                }
                            }
                        }else
                        {
                            $query_sub_select = Submenu::find($request['get_submenu']);
                            //aqui consulto cada uno de los menu que sean igual o mayor al seleccionado para actualizarlos
                            $submenu_query = Submenu::all()->where('position', '>' , $query_sub_select['position']);
                            //dd($menu_query);
                            if ($submenu_query->count()>0) //comprobar que no venga vacio
                            {
                                foreach ($submenu_query as $value) //recorrer el query y actualizo las posiciones
                                {
                                    $query_update = Submenu::find($value['id']);
                                    $query_update->position = $value['position']+1;
                                    $query_update->save();
                                }

                                $position = $query_sub_select['position']+1;
                               
                            }else //si viene vacio es porque se selecciono el ultimo menu
                            {
                                if ($query_sub_select['position'] == Submenu::all()->max('position')) //comprobamos de que es asi 
                                {
                                    $position = $query_sub_select['position']+1;
                                }
                            }

                            $submenu->fill($request);
                            if($submenu->save()) 
                            {
                                $submenu->position = $position;
                                if($submenu->save()) 
                                {
                                    return response()->json(['success' => true, 'message' => trans('message_success')]);
                                }
                            }
                        }
                    }
                }
            }
      //  }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $dato = Submenu::find($id);
        $delete = $dato->delete();
        return response()->json($delete);
    }
}
