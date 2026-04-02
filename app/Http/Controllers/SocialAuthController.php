<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Hash;

class SocialAuthController extends Controller
{
    public function redirect(String $provider)
    {
       try{
           return Socialite::driver($provider)->redirect();
       }catch(\Exception $e)
       {
           return $e->getMessage();
       }
    }

    public function fallback(String $provider)
    {
         try
         {
            $user_socialite = Socialite::driver($provider)->user();

            $user = User::updateOrCreate([
               "name"=> $user_socialite?->getName(),
               "email"=> $user_socialite?->getEmail(),
            ],[
               "password"=> Hash::make($user_socialite?->getEmail()),
            ]);

            Auth::login($user);

            return redirect()->intended(RouteServiceProvider::HOME);
         }catch(\Exception $e){
              return $e->getMessage();
         }
    }
}
