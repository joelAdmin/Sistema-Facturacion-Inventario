<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\SocialGoogleAccountService;
use Socialite;
use App\User;

class SocialAuthGoogleController extends Controller
{
    public function redirect()
    {
       return Socialite::driver('google')->stateless()->redirect();
    }
    /**
     * Return a callback method from google api.
     *
     * @return callback URL from google
     */
    public function callback(SocialGoogleAccountService $service)
    {
       if(!Auth::check())
       {
            $user = $service->createOrGetUser(Socialite::driver('google')->stateless()->user());
            $user = User::find($user->id);
            //sleep(2);
            auth()->login($user);
            if($user->status==0)
            {
                Auth::logout();
                Request::session()->flush();
                return redirect()->to('/');
            }
            $user->save();
        }
        return redirect()->to('/index');
    }
}
