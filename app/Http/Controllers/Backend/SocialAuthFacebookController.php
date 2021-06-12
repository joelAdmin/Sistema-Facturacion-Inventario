<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\SocialFacebookAccountService;
use Socialite;
use App\User;

class SocialAuthFacebookController extends Controller
{
    public function redirect()
    {
       return Socialite::driver('facebook')->stateless()->redirect();
    }
    /**
     * Return a callback method from google api.
     *
     * @return callback URL from google
     */
    public function callback(SocialFacebookAccountService $service)
    {
       if(!Auth::check())
       {
            $user = $service->createOrGetUser(Socialite::driver('facebook')->stateless()->user());
            $user = User::find($user->id);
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
