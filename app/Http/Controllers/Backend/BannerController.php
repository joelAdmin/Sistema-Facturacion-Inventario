<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Backend\Banner;
use App\Models\Backend\Archivo;
use App\Lib\Functions;
use Redirect,Response;

class BannerController extends Controller
{
    
    public function index()
    {
       return  view('backend.view.banner');
    }
    public function create()
    {
        //
    }
    public function store()
    {
        $inputs = Request::all(); //capturo todos los campos del formulario
        $rules = [
           // 'nombre' => 'required|unique:banners,nombre,{$id},id,deleted_at,NULL', //consulto en la tabla empresa que no se repita el nombre
           'nombre' => 'required',
           'contenido' => 'required',
        ];
        $nbr2 = $inputs['count_image']; 
        foreach(range(0, $nbr2) as $index) {
            $rules['image.' . $index] = 'required|image|mimes:jpeg,png';
        }
        $validator = Validator::make($inputs, $rules);//valido los campos basado en las reglas ya definidas
        if($validator->fails()) //si la validacion falla envio los errores a la vista por ajax con json
        { 
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]); 
        }else //sino empezamos a registrar los datos
        {
            $archivos = Request::file('image');
            $url = '/img/banner';
            foreach($archivos as $item)
            {
                //$filename = $evidencia->getClientOriginalName();
                
                $filename        = Functions::renameImg('img_', 'png'); //funcion para crear nombre de imagen aleatorios
                //dd($archivo);
                $archivo         = new Archivo();
                $archivo->nombre = $filename;
                $archivo->tipo   = 'png';
                $archivo->url    = $url;
                if($archivo->save())
                {
                    $archivo_id = $archivo->id;;
                    \Storage::disk('banner')->put($filename,  \File::get($item));  
                    $inputs['archivo_id'] = $archivo_id; 
                }
            }

            $id = Banner::create($inputs)->id;
            if($id)
            {    
               return response()->json(['success' => true, 'message' => trans('message_success')]);
            }
        }
    }
    public function show($id)
    {
        //
    }
    /*public function shows()
    {
        $dato = Banner::paginate(2);
        //dd($dato);
        return view('backend.table.datatable_banner', ['datos' => $dato]);
    }*/

    public function shows()
    {

        return view('backend.table.datatableBanner');
    }

    public function listTable()
    {
        $banners = Banner::all();
        $arreglo =array();
        foreach($banners as $banner)
        {           
            $html = $banner->contenido;
            array_push($arreglo, array('imagen'=>asset(''.$banner->archivo->url.'/'.$banner->archivo->nombre.''), 'id'=>$banner->id, 'nombre'=>$banner->nombre, 'contenido'=>$html));  	
        }
       return datatables()->of($arreglo)->make(true);
        /*if(request()->ajax()) 
        {
            return datatables()->of(Banner::select('*'))
            ->addColumn('action', 'backend.table.action_button')
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
        }*/ // return view('backend.table.datatableBanner');
    }
    public function edit($id)
    {
       $banner = Banner::find($id);
       return view('backend.form.editarBanner', ['banner' => $banner]);
    }
    public function update()
    {
        $request = Request::all();
        $id = (int) $request['id'];
        $banner = Banner::find($id);
        $rules = [
            'nombre' => 'required',
            'contenido' => 'required',
        ];
        $i=0;
        $nbr2 = Request::file('image_');
        if($nbr2<>null)
        {
            $nbr2 = $request['count_image_'];
            foreach(range(0, $nbr2) as $index) 
            {
                $i++;
                $rules['image_.' . $index] = 'required|image|mimes:jpeg,png'; 
            }
        }
        $validator = Validator::make($request, $rules);
        if($validator->fails())
        { //si la validacion falla envio los errores a la vista por ajax con json
            return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]); 
        }else
        {
            $request['archivo_id'] = $banner->archivo_id;
            $banner->fill($request);        
            //if($sede->save()){ 
            if($banner->save())
            {
                if($nbr2<>null)
                {                    
                    $nombre = $banner->archivo->nombre;
                    $images = Request::file('image_');

                    $archivo = Archivo::find($banner->archivo_id);
                    $archivo->nombre = $nombre;

                    if($archivo->save())
                    {
                        foreach($images as $image)
                        {
                            \Storage::disk('banner')->put($nombre,  \File::get($image));  
                        }
                        return response()->json(['success' => true, 'message' => trans('message_success')]);
                    }else
                    {
                        return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);//cambiar
                    }
                }else
                {
                    return response()->json(['success' => true, 'message' => trans('message_success')]);
                }
            }else
            {
                return response()->json(['fail' => true, 'errors' => $validator->getMessageBag()->toArray()]);//cambiar
            }
        }
    }

    public function destroy($id)
    {
        $banner = Banner::where('id',$id)->delete();
        return Response::json($banner);
    }
}
