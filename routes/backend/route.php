<?php
    use Illuminate\Support\Facades\Auth;

    Route::group(['middleware'=>'guest'], function () {
        Route::get('/', 'Backend\AdminController@index')->name('/');
        Route::get('/login', 'Backend\AdminController@index')->name('login');
    });
    Route::group(['middleware' => ['web']], function () 
    {
        Route::get('terminos', function(){
            return view('backend.view.terminos');
        });

        Route::get('/backend/menu/show/{id}', 'Backend\MenuController@show');

        // laravel socialite
        Route::get('auth/facebook', 'Backend\SocialAuthFacebookController@redirect');
        Route::get('auth/facebook/callback', 'Backend\SocialAuthFacebookController@callback');

        Route::get('/redirect', 'Backend\SocialAuthGoogleController@redirect');
        Route::get('/callback', 'Backend\SocialAuthGoogleController@callback');

        Route::get('403', 'Backend\PermissionController@page403');
        //Route::get('licencia', 'Backend\PermissionController@pageLicencia');
        Route::get('licencia', 'Backend\AdminController@pageLicencia');
       
        Route::post('/login', 'Backend\AuthController@login');
        Route::post('/backend/app/store', 'Backend\AdminController@storeNewApp');
        Route::post('/validarsms', 'Backend\AuthController@validatesms');
        Route::get('/backend/app/resendcode', 'Backend\AuthController@resendcode');
        Route::get('/backend/app/validatesmsajax/{app_id}/{user_id}', 'Backend\AuthController@validatesmsajax');
        Route::get('/backend/app/validacodepassajax/{app_id}/{user_id}', 'Backend\AuthController@validacodepassajax');
        Route::post('/backend/app/passbackemail', 'Backend\AuthController@passbackemail');
        Route::get('/backend/app/resendcodepass', 'Backend\AuthController@resendcodepass');
        Route::post('/validacodepass', 'Backend\AuthController@validacodepass');
        Route::post('/updatepass', 'Backend\UserController@updatepass');
            
        Route::get('/index/dashboard/fechaBox/{fecha}', 'Backend\AdminController@fechaBox')->middleware('auth');
        Route::get('/backend/compra/listTable', 'Backend\CompraController@listTable')->middleware('auth');
        Route::get('/backend/venta/listTable', 'Backend\VentaController@listTable')->middleware('auth');
        Route::get('/backend/producto/listTable', 'Backend\ProductoController@listTable')->middleware('auth');

        Route::group(['middleware' => ['fechalicencia', 'auth']], function()
        {

            Route::get('/index', 'Backend\AdminController@inicio');
            Route::get('/index/{anio}', 'Backend\AdminController@inicio');    

            Route::get('/backend/informe/compra', 'Backend\CompraController@informe');
            Route::get('/backend/informe/venta', 'Backend\VentaController@informe');
            Route::get('/backend/informe/traslado', 'Backend\TrasladoController@informe');         

            Route:: get('/permission/index', 'Backend\PermissionController@index')->middleware('auth');
            Route:: get('/permission/listTable/', 'Backend\PermissionController@listTable');
            Route:: get('/permission/update', 'Backend\PermissionController@update');

            Route::get('/logout', 'Backend\AuthController@logout');

            Route::get('/backend/user/store',  'Backend\UserController@index');
            Route::post('/backend/user/store', 'Backend\UserController@store');
            Route::get('/backend/user/listTable', 'Backend\UserController@listTable');
            Route::get('/backend/user/destroy/{id}', 'Backend\UserController@destroy');
            Route::get('/backend/user/edit/{id}', 'Backend\UserController@edit');
            Route::put('/backend/user/update', ['as' => 'backend.user.update', 'uses' => 'Backend\UserController@update']);

            Route::get('/backend/vpago/newForm/{id}',  'Backend\VpagoController@newForm');
            Route::post('/backend/vpago/store',  'Backend\VpagoController@store');
            Route::post('/backend/vpago/storeModal',  'Backend\VpagoController@storeModal');
            Route::get('/backend/vpago/store',  'Backend\VpagoController@index');
            Route::get('/backend/vpago/show/{id}',  'Backend\VpagoController@show');
            Route::get('/backend/vpago/showModal/{id}',  'Backend\VpagoController@showModal');
            Route::get('/backend/vpago/listTable', 'Backend\VpagoController@listTable');
            Route::get('/backend/vpago/destroy/{id}', 'Backend\VpagoController@destroy');
            
            Route::get('/backend/cpago/newForm/{id}',  'Backend\CpagoController@newForm');
            Route::post('/backend/cpago/store',  'Backend\CpagoController@store');

            Route::post('/backend/cpago/storeModal',  'Backend\CpagoController@storeModal');
            Route::get('/backend/cpago/store',  'Backend\CpagoController@index');
            Route::get('/backend/cpago/show/{id}',  'Backend\CpagoController@show');
            Route::get('/backend/cpago/showModal/{id}',  'Backend\CpagoController@showModal');
            Route::get('/backend/cpago/listTable', 'Backend\CpagoController@listTable');
            Route::get('/backend/cpago/destroy/{id}', 'Backend\CpagoController@destroy');

            Route::get('/backend/banner/store',  'Backend\BannerController@index');
            Route::post('/backend/banner/store', 'Backend\BannerController@store');
            Route::get('/backend/banner/shows', 'Backend\BannerController@shows');
            Route::get('/backend/banner/listTable', 'Backend\BannerController@listTable');
            Route::get('/backend/banner/destroy/{id}', 'Backend\BannerController@destroy');
            Route::get('/backend/banner/edit/{id}', 'Backend\BannerController@edit');
            Route::put('/backend/banner/update', ['as' => 'backend.banner.update', 'uses' => 'Backend\BannerController@update']);
            // Menu de opciones 
            Route::get('/backend/menu/store',  'Backend\MenuController@index');
            Route::post('/backend/menu/store', 'Backend\MenuController@store');
            Route::get('/backend/menu/shows',  'Backend\MenuController@shows');
            Route::get('/backend/menu/listTable', 'Backend\MenuController@listTable');
            Route::get('/backend/menu/edit/{id}', 'Backend\MenuController@edit');
            Route::put('/backend/menu/update', ['as' => 'backend.menu.update', 'uses' => 'Backend\MenuController@update']);
            Route::get('/backend/menu/destroy/{id}', 'Backend\MenuController@destroy');

            Route::get('/backend/submenu/store',  'Backend\SubmenuController@index');
            Route::get('/backend/submenu/show/{id}', 'Backend\SubmenuController@show');
            Route::get('/backend/submenu/edit/{id}', 'Backend\SubmenuController@edit');
            Route::put('/backend/submenu/update', ['as' => 'backend.submenu.update', 'uses' => 'Backend\SubmenuController@update']);
            Route::post('/backend/submenu/store', 'Backend\SubmenuController@store');
            Route::get('/backend/submenu/listTable', 'Backend\SubmenuController@listTable');
            Route::get('/backend/submenu/destroy/{id}', 'Backend\submenuController@destroy');

            Route::get('/backend/noticia/store',  'Backend\NoticiaController@index');
            Route::post('/backend/noticia/store',  'Backend\NoticiaController@store');
            Route::get('/backend/noticia/listTable', 'Backend\NoticiaController@listTable');
            Route::get('/backend/noticia/destroy/{id}', 'Backend\NoticiaController@destroy');
            Route::get('/backend/noticia/edit/{id}', 'Backend\NoticiaController@edit');
            Route::put('/backend/noticia/update', ['as' => 'backend.noticia.update', 'uses' => 'Backend\NoticiaController@update']);

            //Route::group(['middleware' =>['permission:datoiniciales']], function(){});
            Route::get('/backend/producto/store',  'Backend\ProductoController@index');
            Route::post('/backend/producto/store',  'Backend\ProductoController@store');
            
            Route::get('/backend/producto/destroy/{id}', 'Backend\ProductoController@destroy');
            Route::get('/backend/producto/edit/{id}', 'Backend\ProductoController@edit');
            Route::put('/backend/producto/update', ['as' => 'backend.producto.update', 'uses' => 'Backend\ProductoController@update']);
            Route::get('/backend/producto/select2',  'Backend\ProductoController@select2');
            Route::get('/backend/producto/select2All',  'Backend\ProductoController@select2All');
            Route::get('/backend/producto/select2AllCompra',  'Backend\ProductoController@select2AllCompra');
            Route::get('/backend/producto/newFormModal',  'Backend\ProductoController@newFormModal');
            
            Route::get('/backend/bodega/store',  'Backend\BodegaController@index');
            Route::post('/backend/bodega/store',  'Backend\BodegaController@store');
            Route::get('/backend/bodega/listTable', 'Backend\BodegaController@listTable');
            Route::get('/backend/bodega/destroy/{id}', 'Backend\BodegaController@destroy');
            Route::get('/backend/bodega/edit/{id}', 'Backend\BodegaController@edit');
            Route::put('/backend/bodega/update', ['as' => 'backend.bodega.update', 'uses' => 'Backend\BodegaController@update']);

            Route::get('/backend/marca/newFormModal',  'Backend\MarcaController@newFormModal');
            Route::get('/backend/marca/select2',  'Backend\MarcaController@select2');
            Route::post('/backend/marca/store',  'Backend\MarcaController@store');

            Route::get('/backend/categoria/store',  'Backend\CategoriaController@index');
            Route::post('/backend/categoria/store',  'Backend\CategoriaController@store');
            Route::get('/backend/categoria/listTable', 'Backend\CategoriaController@listTable');
            Route::get('/backend/categoria/destroy/{id}', 'Backend\CategoriaController@destroy');
            Route::get('/backend/categoria/edit/{id}', 'Backend\CategoriaController@edit');
            Route::put('/backend/categoria/update', ['as' => 'backend.categoria.update', 'uses' => 'Backend\CategoriaController@update']);
            Route::get('/backend/categoria/newForm',  'Backend\CategoriaController@newForm');
            Route::get('/backend/categoria/select2',  'Backend\CategoriaController@select2');

            Route::get('/backend/traslado/store',  'Backend\TrasladoController@index');

            Route::get('/backend/traslado/storeTemp',  'Backend\TrasladoController@storeTemp');

            Route::get('/backend/traslado/validarTemp/', 'Backend\TrasladoController@validarTemp');
            Route::post('/backend/traslado/store',  'Backend\TrasladoController@store');
            Route::get('/backend/comtrasladopra/listTableInforme', 'Backend\TrasladoController@listTableInforme');
            Route::get('/backend/traslado/listTable', 'Backend\TrasladoController@listTable');
            Route::get('/backend/traslado/listTableTemp', 'Backend\TrasladoController@listTableTemp');
            Route::get('/backend/traslado/destroy/{id}', 'Backend\TrasladoController@destroy');
            Route::get('/backend/traslado/destroyTemp/{id}', 'Backend\TrasladoController@destroyTemp');
            Route::get('/backend/traslado/destroyTempAll/{codigo}', 'Backend\TrasladoController@destroyTempAll');
            Route::get('/backend/traslado/edit/{id}', 'Backend\TrasladoController@edit');
            Route::get('/backend/traslado/show/{id}', 'Backend\TrasladoController@show');
            Route::get('/backend/traslado/updateCant', 'Backend\TrasladoController@updateCant');
            Route::get('/backend/traslado/mostrarProducto', 'Backend\TrasladoController@mostrarProducto');
            Route::put('/backend/traslado/update', ['as' => 'backend.traslado.update', 'uses' => 'Backend\TrasladoController@update']);

            Route::get('/backend/gasto/store',  'Backend\GastoController@index');
            Route::post('/backend/gasto/store',  'Backend\GastoController@store');
            Route::get('/backend/tipogasto/newFormTipogasto',  'Backend\GastoController@newFormTipogasto');
            Route::get('/backend/tipogasto/select2',  'Backend\GastoController@tipogastoSelect2');
            Route::post('/backend/tipogasto/storeTipogasto',  'Backend\GastoController@storeTipogasto');
            Route::get('/backend/gasto/listTable', 'Backend\GastoController@listTable');
            Route::get('/backend/gasto/anular/{id}', 'Backend\GastoController@anular');
            Route::get('/backend/gasto/destroy/{id}', 'Backend\GastoController@destroy');

            
            Route::get('/backend/compra/factura/store',  'Backend\CompraController@index')->middleware('permission:gastos');;
            Route::post('/backend/compra/factura/store',  'Backend\CompraController@store');
            Route::get('/backend/compra/storeTemp',  'Backend\CompraController@storeTemp');
            Route::get('/backend/compra/storeCodigoTemp',  'Backend\CompraController@storeCodigoTemp');
           
            Route::get('/backend/compra/listTableInforme', 'Backend\CompraController@listTableInforme');
            Route::get('/backend/compra/listTableResumen', 'Backend\CompraController@listTableResumen');            
            Route::get('/backend/compra/listTableTemp', 'Backend\CompraController@listTableTemp');
            Route::get('/backend/compra/modalFactura/{id}', 'Backend\CompraController@modalFactura');
            Route::get('/backend/compra/updateCant', 'Backend\CompraController@updateCant');
            Route::get('/backend/compra/updatePrecio', 'Backend\CompraController@updatePrecio');
            Route::get('/backend/compra/updateDescuento', 'Backend\CompraController@updateDescuento');
            Route::get('/backend/compra/updateDetalle', 'Backend\CompraController@updateDetalle');
            Route::get('/backend/compra/anular/{id}', 'Backend\CompraController@anular');
            Route::get('/backend/compra/showFactura/{id}', 'Backend\CompraController@showFactura');
            Route::get('/backend/compra/pdfBoleta/{id}', 'Backend\CompraController@pdfBoleta');
            //Route::get('/backend/compra/impuestoSelect2', 'Backend\CompraController@impuestoSelect2');
            Route::get('/backend/compra/updateImpuesto', 'Backend\CompraController@updateImpuesto');
            Route::get('/backend/compra/destroyTemp/{id}', 'Backend\CompraController@destroyTemp');
            Route::get('/backend/compra/destroyTempAll/{codigo}', 'Backend\CompraController@destroyTempAll');            
            Route::get('/backend/compra/validarTemp/', 'Backend\CompraController@validarTemp');
            Route::get('/backend/compra/select2', 'Backend\CompraController@select2');

            Route::get('/backend/empresa/store',  'Backend\EmpresaController@index');
            Route::post('/backend/empresa/store',  'Backend\EmpresaController@store');
            Route::put('/backend/empresa/update', ['as' => 'backend.empresa.update', 'uses' => 'Backend\EmpresaController@update']);

            Route::get('/backend/venta/factura/store',  'Backend\VentaController@index');
            Route::post('/backend/venta/factura/store',  'Backend\VentaController@store');
            
            Route::get('/backend/venta/listTableInforme', 'Backend\VentaController@listTableInforme');
            Route::get('/backend/venta/listTableTemp', 'Backend\VentaController@listTableTemp');
            Route::get('/backend/venta/listTableResumen', 'Backend\VentaController@listTableResumen');
            Route::get('/backend/venta/storeTemp',  'Backend\VentaController@storeTemp');
            Route::get('/backend/venta/storeCodigoTemp',  'Backend\VentaController@storeCodigoTemp');
            Route::get('/backend/venta/updateCant', 'Backend\VentaController@updateCant');
            Route::get('/backend/venta/updatePrecio', 'Backend\VentaController@updatePrecio');
            Route::get('/backend/venta/updateDescuento', 'Backend\VentaController@updateDescuento');
            Route::get('/backend/venta/updateDetalle', 'Backend\VentaController@updateDetalle');
            //Route::get('/backend/venta/impuestoSelect2', 'Backend\VentaController@impuestoSelect2');
            Route::get('/backend/venta/updateImpuesto', 'Backend\VentaController@updateImpuesto');
            Route::get('/backend/venta/resumen_temp', 'Backend\VentaController@resumen_temp');
            Route::get('/backend/venta/modalFactura/{id}', 'Backend\VentaController@modalFactura');
            Route::get('/backend/venta/showFactura/{id}', 'Backend\VentaController@showFactura');
            Route::get('/backend/venta/anular/{id}', 'Backend\VentaController@anular');
            Route::get('/backend/venta/pdfBoleta/{id}', 'Backend\VentaController@pdfBoleta');            
            Route::get('/backend/venta/destroyTemp/{id}', 'Backend\VentaController@destroyTemp');
            Route::get('/backend/venta/destroyTempAll/{codigo}', 'Backend\VentaController@destroyTempAll');
            Route::get('/backend/venta/validarTemp/', 'Backend\VentaController@validarTemp');
            Route::get('/backend/venta/select2', 'Backend\VentaController@select2');

            Route::get('/backend/venta/imprimirTicket', 'Backend\VentaController@imprimirTicket');

            Route::get('/backend/proveedore/store',  'Backend\ProveedoreController@store');
            Route::post('/backend/proveedore/store',  'Backend\ProveedoreController@store');
            Route::get('/backend/proveedore/newForm',  'Backend\ProveedoreController@newForm');
            Route::get('/backend/proveedore/select2',  'Backend\ProveedoreController@select2');

            Route::get('/backend/cliente/store',  'Backend\ClienteController@store');
            Route::post('/backend/cliente/store',  'Backend\ClienteController@store');
            Route::get('/backend/cliente/newForm',  'Backend\ClienteController@newForm');
            //Route::get('/backend/cliente/shows',  'Backend\ClienteController@shows');
            Route::get('/backend/cliente/select2',  'Backend\ClienteController@select2');

            Route::get('/archivo/show/{id}', 'Backend\ArchivoController@show')->middleware('auth');
            Route::get('/backend/archivo/destroy/{id}', 'Backend\ArchivoController@destroy');

            Route::get('/backend/subcategoria/get_shows/{id}', 'Backend\SubcategoriaController@get_shows');
            Route::get('/backend/modelo/select_shows/{id}', 'Backend\ModeloController@select_shows');
            Route::get('/backend/unidade/select_shows/{id}', 'Backend\UnidadeController@select_shows');
            Route::get('/backend/dato/select2', 'Backend\DatoController@select2');
            Route::get('/backend/dato/store', 'Backend\DatoController@newFrom');
            Route::post('/backend/dato/store', 'Backend\DatoController@store');

            Route::get('/backend/impuesto/newForm',  'Backend\ImpuestoController@newForm');
            Route::post('/backend/impuesto/store',  'Backend\ImpuestoController@store');
            Route::get('/backend/impuesto/select2', 'Backend\ImpuestoController@select2');

            Route::get('/backend/banco/newForm', 'Backend\CuentaController@newForm');
            Route::get('/backend/banco/store', 'Backend\CuentaController@index');
            Route::post('/backend/banco/store', 'Backend\CuentaController@store');
            Route::get('/backend/banco/listTable', 'Backend\CuentaController@listTable');
            Route::get('/backend/banco/destroy/{id}', 'Backend\CuentaController@destroy');
            Route::get('/backend/banco/edit/{id}', 'Backend\CuentaController@edit');
            Route::put('/backend/banco/update', ['as' => 'backend.banco.update', 'uses' => 'Backend\CuentaController@update']);

            Route::get('/backend/cingreso/store', 'Backend\CingresoController@index');
            Route::post('/backend/cingreso/store', 'Backend\CingresoController@store');
            Route::get('/backend/cingreso/listTable', 'Backend\CingresoController@listTable');
            Route::get('/backend/cingreso/destroy/{id}', 'Backend\CingresoController@destroy');
            Route::get('/backend/cingreso/edit/{id}', 'Backend\CingresoController@edit');
            Route::put('/backend/cingreso/update', ['as' => 'backend.cingreso.update', 'uses' => 'Backend\CingresoController@update']);
            Route::get('/backend/cingreso/categoria/select2', 'Backend\CingresoController@select2Categoria');
            Route::get('/backend/cingreso/cuenta/select2', 'Backend\CingresoController@select2Cuenta');
            Route::get('/backend/cingreso/listTable', 'Backend\CingresoController@listTable');

            Route::get('/backend/cgasto/store', 'Backend\CgastoController@index');
            Route::post('/backend/cgasto/store', 'Backend\CgastoController@store');
            Route::get('/backend/cgasto/listTable', 'Backend\CgastoController@listTable');
            Route::get('/backend/cgasto/edit/{id}', 'Backend\CgastoController@edit');
            Route::put('/backend/cgasto/update', ['as' => 'backend.cgasto.update', 'uses' => 'Backend\CgastoController@update']);
            Route::get('/backend/cgasto/destroy/{id}', 'Backend\CgastoController@destroy');
            
            //Route::get('/backend/cingreso/destroy/{id}', 'Backend\CingresoController@destroy');
            //Route::get('/backend/cingreso/edit/{id}', 'Backend\CingresoController@edit');
            //Route::put('/backend/cingreso/update', ['as' => 'backend.cingreso.update', 'uses' => 'Backend\CingresoController@update']);
            //Route::get('/backend/cingreso/categoria/select2', 'Backend\CingresoController@select2Categoria');
            //Route::get('/backend/cingreso/cuenta/select2', 'Backend\CingresoController@select2Cuenta');
            //Route::get('/backend/cingreso/listTable', 'Backend\CingresoController@listTable');
        });
    });