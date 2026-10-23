<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Firebase\JWT\JWT;

class LoginController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        if (!$request->filled('email')) {
            return response()->json([
                'error' => 'MissingParamError: email'
            ], 400);
        }

        if (!filter_var($request->input('email'), FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'error' => 'InvalidParamError: email'
            ], 400);
        }

        if (!$request->filled('password')) {
            return response()->json([
                'error' => 'MissingParamError: password'
            ], 400);
        }


        //Ele procura o usuário pelo e-mail no MongoDB e verifica se a senha informada corresponde à senha armazenada. Se o e-mail não existir ou a senha estiver incorreta, retorna HTTP 401.
        $user = \App\Models\User::where('email', $request->input('email'))->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check(
            $request->input('password'),
            $user->password
        )) {
            return response()->json([
                'error' => 'Unauthorized'
            ], 401);    
        }

        $accessToken = JWT::encode(
            ['_id' => (string) $user->getKey()],
            env('JWT_SECRET'),
            'HS256'
        );

        $user->accessToken = $accessToken;
        $user->save();

        return response()->json([
            'accessToken' => $accessToken
        ], 200);



    }
}

