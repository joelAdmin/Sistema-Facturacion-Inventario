<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use App\Models\Frontend\Menu;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Redirect,Response;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $menu = Menu::all()->pluck('nombre', 'id');
        return  view('backend.view.menu', ['menu' => $menu]);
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
        $request = Request::all();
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
		
		$rules = [ 'nombre'   => 'required',];
		if(isset($request['evento']))
        {
			$request['evento'] = 1;
			$rules['contenido'] ='required';
        }else
        {
			$request['evento'] = 0;
			$rules['url'] ='required';
			
        }
   
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        {
             return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
        }else
        {
            if($menu->count()== 0) //si menu esta vacio quiere decir que es el primer registro
			{
                $request['position'] = 1;
          		$id = Menu::create($request)->id;
          		if($id) 
          		{
                    return response()->json(['success' => true, 'message' => trans('message_success')]);         
          		}
			}else //se tiene que regitrar de acuerdo al aposicion que seleccione
			{
                if ($request['orden']==0) //si posicion es igual a "antes"
				{
					if(empty($request['get_menu'])) //si esta vacio lo regitro de primero
					{
						//aqui consulto cada uno de los menu que sean igual o mayor al primero para actualizarlos
						$menu_query = Menu::all()->where('position', '>=' , 1);
						if ($menu_query->count()>0) //comprobar que no venga vacio
						{
							foreach ($menu_query as $value) //recorrer el query y actualizo las posiciones
							{
								$query_update = Menu::find($value['id']);
								$query_update->position = $value['position']+1;
								$query_update->save();
								//echo  $value['id_Men'].'=>'.$value['position_men'].'<br>';
							}
							$id = Menu::create($request)->id;
			          		if($id) 
			          		{
			          			$query_menu = Menu::find($id); //consulto el menu registrado
			          			$query_menu->position = 1; // y le asigno la posicion 1
			          			$query_menu->save();           //guardo
			          			return response()->json(['success' => true, 'message' => trans('message_success')]);
			          		}
						}
						//echo 'si esta vacio lo regitro de primero';
					}else //si selecciona un menu lo registro de acuerdo a la posicion
					{
						$query_men_select = Menu::find($request['get_menu']);
						//dd($query_men_select['position_men']);
						//aqui consulto cada uno de los menu que sean igual o mayor al seleccionado para actualizarlos
						$menu_query = Menu::all()->where('position', '>=' , $query_men_select['position']);
						if ($menu_query->count()>0) //comprobar que no venga vacio
						{
							foreach ($menu_query as $value) //recorrer el query y actualizo las posiciones
							{
					
								$query_update = Menu::find($value['id']);
								$query_update->position = $value['position']+1;
								$query_update->save();
								//echo  $value['id_Men'].'=>'.$value['position_men'].'<br>';
							}
							$id = Menu::create($request)->id;
			          		if($id) 
			          		{
			          			$query_menu = Menu::find($id); //consulto el menu registrado
			          			$query_menu->position = $query_men_select['position']; // y le asigno la posicion 1
			          			$query_menu->save();           //guardo
			          			return response()->json(['success' => true, 'message' => trans('message_success')]);
			          		}
						}
					}

				}elseif ($request['orden']==1) //si posicion es igual despues dd
				{
					if(empty($request['get_menu'])) //si esta vacio lo regitro de ultimo
					{
						$menu_query = Menu::all()->max('position');
						if($menu_query<>null) //comprobar que no venga vacio
						{
							$position = $menu_query+1; //y le asigno la posicion ultima
						}else
						{
						 	$position = 1; //sino asumo que es el primer registro 
						}
						$id = Menu::create($request)->id; //registramos el menu
			          	if($id) 
			          	{
			          		$query_menu = Menu::find($id); //consulto el menu registrado
			          		$query_menu->position = $position; // y le asigno la posicion ultima
			          		$query_menu->save();           //guardo
			          		return response()->json(['success' => true, 'message' => trans('message_success')]);
			          	}
					}else
					{
						$query_men_select = Menu::find($request['get_menu']);
						//aqui consulto cada uno de los menu que sean igual o mayor al seleccionado para actualizarlos
						$menu_query = Menu::all()->where('position_men', '>' , $query_men_select['position']);
						//dd($menu_query);
						if ($menu_query->count()>0) //comprobar que no venga vacio
						{
							foreach ($menu_query as $value) //recorrer el query y actualizo las posiciones
							{
					
								$query_update = Menu::find($value['id']);
								$query_update->position = $value['position']+1;
								$query_update->save();
							}
							$position = $query_men_select['position']+1;
							/*
							$id_Men = MenuModel::create($request)->id_Men;
			          		if($id_Men) 
			          		{
			          			$query_menu = MenuModel::find($id_Men); //consulto el menu registrado
			          			$query_menu->position_men = $query_men_select['position_men']+1; // y le asigno la posicion 1
			          			$query_menu->save();           //guardo
			          			return Redirect::to('/newMenu')->with('menssage_success', trans('message.success_save'));
			          		}*/
						}else //si viene vacio es porque se selecciono el ultimo menu
						{
							if ($query_men_select['position'] == Menu::all()->max('position')) //comprobamos de que es asi 
							{
								$position = $query_men_select['position']+1;
							}
						}

						$id = Menu::create($request)->id;
				        if($id) 
				        {
				          	$query_menu = Menu::find($id); //consulto el menu registrado
				          	$query_menu->position = $position; // y le asigno la posicion 1
				          	if ($query_menu->save()) 
				          	{      
				          		return response()->json(['success' => true, 'message' => trans('message_success')]);
				          	}
				        }
					}
				}
               // return response()->json(['success' => true, 'message' => trans('message_success')]);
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
        $menu = Menu::find($id);
        return response()->json($menu);
	}
	
	public function showAjax($id)
    {
		$menu = Menu::find($id);
		return response()->json($menu);
        //return view('frontend.view.contenidoMenu', ['menu' => $menu]);
    }

    public function shows()
    {
        return view('backend.table.datatableMenu');
    }

    public function listTable()
    {
        $menus = Menu::all();
        $arreglo =array();
        foreach($menus as $menu)
        {           
            array_push($arreglo, array('id' => $menu->id, 'nombre' => $menu->nombre, 'url'=>$menu->url, 'evento'=>$menu->evento, 'contenido'=>$menu->contenido, 'position' => $menu->position));  	
        }
       return datatables()->of($arreglo)->make(true);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $menu = Menu::find($id);
        $menus = Menu::all()->pluck('nombre', 'id');
        return view('backend.form.editarMenu', ['data' => $menu, 'menus' => $menus]);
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
		if(Request::ajax())
		{
      		$request = Request::all();
        	$id = $request['id'];
            $bandera = false;
            $position = 0;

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
       
        	if(empty($request['get_menu'])) 
        	{
        		$rules = ['nombre' => 'required'];
        		$bandera = true;
        	}else
        	{
        		$rules = ['nombre' => 'required'];
        		$bandera = false;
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
        	
	        $validator = Validator::make($request, $rules); 
	        if($validator->fails()) 
	        {
                return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);
	        }else
	        {
	        	$menu = Menu::find($id);
	        	if(empty($request['get_menu']) && empty($request['orden'])) // si los dos estan vacios
	        	{
	        		//return array('fail' => true, 'errors' => $validator->getMessageBag()->toArray());
	        		$menu->fill($request);
	        		if($menu->save()) 
	        		{
                        return response()->json(['success' => true, 'message' => trans('message_success')]);
	        		}
	        	}else
	        	{
	        		
	        		if($request['orden'] == 0) //si posicion es igual a "antes"
					{
						if(empty($request['get_menu'])) //si esta vacio lo regitro de primero
						{
							//aqui consulto cada uno de los menu que sean igual o mayor al primero para actualizarlos
							$menu_query = Menu::all()->where('position', '>=' , 1);
							if ($menu_query->count()>0) //comprobar que no venga vacio
							{
								foreach ($menu_query as $value) //recorrer el query y actualizo las posiciones
								{
						
									$query_update = Menu::find($value['id']);
									$query_update->position = $value['position']+1;
									$query_update->save();
								}
								$menu->fill($request);
				          		if($menu->save()) 
				          		{
				          			//$query_menu = MenuModel::find($id); //consulto el menu registrado
				          			$menu->position = 1; //y le asigno la posicion 1
				          			if($menu->save()) 
				          			{
				          				return response()->json(['success' => true, 'message' => trans('message_success')]);
				          			}
				          		}
							}
							//echo 'si esta vacio lo regitro de primero';
						}else //si selecciona un menu lo registro de acuerdo a la posicion
						{
							$query_men_select = Menu::find($request['get_menu']);
							//dd($query_men_select['position_men']);
							//aqui consulto cada uno de los menu que sean igual o mayor al seleccionado para actualizarlos
							$menu_query = Menu::all()->where('position', '>=' , $query_men_select['position']);
							if ($menu_query->count()>0) //comprobar que no venga vacio
							{
								foreach ($menu_query as $value) //recorrer el query y actualizo las posiciones
								{
						
									$query_update = Menu::find($value['id']);
									$query_update->position = $value['position']+1;
									$query_update->save();
									//echo  $value['id_Men'].'=>'.$value['position_men'].'<br>';
								}
								//$id_Men = MenuModel::create($request)->id_Men;
								$menu->fill($request);
				          		if($menu->save()) 
				          		{
				          			$menu->position = $query_men_select['position'];
				          			if ($menu->save()) 
				          			{
				          				return response()->json(['success' => true, 'message' => trans('message_success')]);
				          			}
				          		}
							}
						}

					}elseif ($request['orden'] == 1) //si posicion es igual despues dd
					{
						if(empty($request['get_menu'])) //si esta vacio lo regitro de ultimo
						{
							$menu_query = Menu::all()->max('position');
							if($menu_query<>null) //comprobar que no venga vacio
							{
								$position = $menu_query+1; //y le asigno la posicion ultima
							}else
							{
							 	$position = 1; //sino asumo que es el primer registro 
							}

							//$id_Men = MenuModel::create($request)->id_Men; //registramos el menu
							$menu->fill($request);
				          	if($menu->save()) 
				          	{
				          		$menu->position = $position;
				          		if ($menu->save()) 
				          		{
				          			return response()->json(['success' => true, 'message' => trans('message_success')]);
				          		}
				          	}
						}else
						{
							$query_men_select = Menu::find($request['get_menu']);
							//aqui consulto cada uno de los menu que sean igual o mayor al seleccionado para actualizarlos
							$menu_query = Menu::all()->where('position', '>' , $query_men_select['position']);
							//dd($menu_query);
							if ($menu_query->count()>0) //comprobar que no venga vacio
							{
								foreach ($menu_query as $value) //recorrer el query y actualizo las posiciones
								{
									$query_update = Menu::find($value['id']);
									$query_update->position = $value['position']+1;
									$query_update->save();
								}

								$position = $query_men_select['position']+1;
								/*
								$menu->fill($request);
								if($menu->save()) 
								{
									$menu->position_men = $query_men_select['position_men']+1;
									if($menu->save()) 
				          			{
				          				return array('success' => true, 'message' => trans('message.success_update'), 'tr_id' => $id);
				          			}
								}*/
							}else //si viene vacio es porque se selecciono el ultimo menu
							{
								if ($query_men_select['position'] == Menu::all()->max('position')) //comprobamos de que es asi 
								{
									$position = $query_men_select['position']+1;
								}
							}

							$menu->fill($request);
							if($menu->save()) 
							{
								$menu->position = $position;
								if($menu->save()) 
				          		{
				          			return response()->json(['success' => true, 'message' => trans('message_success')]);
				          		}
							}
						}
					}
	        	}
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
        $dato = Menu::find($id);
        $delete = $dato->delete();
        return response()->json($delete);
    }
}
