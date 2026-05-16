<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegistrationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //

    public function registration(RegistrationRequest $request)
    {
        $user=User::create([
            'name'=>$request->name,
            'phone_number'=>$request->phone_number,
            'password'=>Hash::make($request->password),
            'address'=>$request->address,
            'date_of_birth'=>$request->date_of_birth,
        ]);

        $token=$user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'=>true,
            'message'=>'User registered successfully',
            'data'=>$user,
            'access_token'=>$token,
            'token_type'=>'Bearer',
        ]);
    }

    public function login(LoginRequest $request)
    {
        $user=User::where('phone_number',$request->phone_number)->first();

        if(!$user){
            return response()->json([
                'success'=>false,
                'message'=>'User not found',
            ],404);
        }

        if(!Hash::check($request->password,$user->password)){
            return response()->json([
                'success'=>false,
                'message'=>'Invalid password',
            ],401);
        }

        $token=$user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'=>true,
            'message'=>'User logged in successfully',
            'data'=>$user,
            'access_token'=>$token,
            'token_type'=>'Bearer',
        ]);
    }
}
