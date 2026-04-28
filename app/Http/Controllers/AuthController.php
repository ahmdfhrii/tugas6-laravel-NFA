<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    public function register(Request $request){
        //1. Setup validator
        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'password' => 'required|min:8'
        ]);
        //2. Cek validator
        if ($validator->fails()){
            return response()->json($validator->errors(), 422);
        }
        //3. Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);
        //4. Cek keberhasilan
        if ($user){
            return response()->json([
                'Success' => true,
                'Message' => 'user created successfully',
                'data' => $user
            ], 201);
        }
        //5. Cek gagal
        return response()->json([
            'success' => false,
            'message' => 'user creation faild'
            
        ], 409);
    }

    public function login(Request $request){
        // 1. setup validator
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. cek validator
        if ($validator->fails()){
            return response()->json($validator->errors(), 422);
        }
        // 3. get keredensial dari request
        $credentials = $request->only('email', 'password');

        // 4. cek isFailed
        if (!$token = auth()->guard('api')->attempt($credentials)){
            return response()->json([
                'success' => false,
                'message' => 'email atau password salah'
            ], 401);
        }
        // 5. cek isSuccess
        return response()->json([
            'success' => true,
            'message' => 'login successfully',
            'user'=> auth()->guard('api')->user(),
            'token'=> $token
        ], 200);
    }

    public function logout(Request $request){
        // try
        // 1. invalidete token
        // 2. cek isSuccess

        // catch
        // 1. cek isFailed

        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json([
                'success'=> true,
                'message'=> 'Logout successfully'
            ], 200);
        }catch (JWTException $e) {
            return response()->json([
                'success'=> false,
                'message'=> 'Logout failed!'
            ], 500);
        }
    }
}
