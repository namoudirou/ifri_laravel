<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
       try{
            $request->validate([
                    "email"=>"required|email",
                    "password"=>"required|min:4"
                ]);

                $user = User::where("email",$request->email)->first();

                if(!$user || !Hash::check($request->password,$user->password))
                {
                   throw ValidationException::withMessages(["email"=>"Les identifiants sont incorrectes"]);
                }
                Auth::login($user);
        return response()->json([
            "message"=>"Utilisateur connecté",
            "token"=> $user->createToken($request->email)->plainTextToken
        ]);
       }catch(Exception $e){
            return response()->json([
               "error"=> $e->getMessage()
            ]);
       }
    }

    public function register(Request $request)
    {
        try {
            $data = $request->validate([
                "name"=>"required|string|min:3",
                "email"=>"required|email",
                "password"=>"required|min:4"
            ]);
            User::create($data);

            return response()->json([
                "message"=>"Utilisateur enregistrer"
            ]);
        } catch (Exception $e) {
            return response()->json([
               "error"=> $e->getMessage()
            ]);
        }
    }

    public function logout()
    {
        try{
            $user = auth()->user();
            if($user)
            {
                $user?->tokens()?->delete();
                return response()->json([
                   "message"=> "Utilisateur deconnecté"
                ]);
            }
            return response()->json([
               "message"=> "Une erreur est survenue"
            ]);
        }catch(Exception $e)
        {
            return response()->json([
               "error"=> $e->getMessage()
            ]);
        }
    }
}
