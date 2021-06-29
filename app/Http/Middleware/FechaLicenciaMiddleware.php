<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Backend\App;

class FechaLicenciaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(\Auth::check())
        {
            $app = App::find(\Auth::User()->app_id);
            if($app->fechafin == date('Y-m-d'))
            {
                 return redirect('/licencia');
                //return redirect()->to('/');
            }
        }
        return $next($request);
    }
}
