<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::group(['middleware' => ['web']], function () 
{
   // Route::get('/', 'Frontend\PaginaController@index');
   //Route::get('/', 'Backend\AdminController@index');
    Route::get('/backend/menu/showAjax/{id}', 'Backend\MenuController@showAjax');
    Route::get('/backend/submenu/showAjax/{id}', 'Backend\SubmenuController@showAjax');
    Route::get('/frontend/noticias', 'Frontend\PaginaController@noticias');
    Route::get('/frontend/noticia/show/{id}', 'Frontend\PaginaController@showNoticia');
});
Route::get('/clear', function() {

    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
 
    return "Cleared!";
 
 });