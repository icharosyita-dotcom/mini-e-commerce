<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);
        $user  = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'user',
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['success'=>true,'message'=>'Registrasi berhasil',
            'data'=>['user'=>$user,'access_token'=>$token,'token_type'=>'Bearer']], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate(['email'=>'required|email','password'=>'required']);
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['success'=>false,'message'=>'Email atau password salah'], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['success'=>true,'message'=>'Login berhasil',
            'data'=>['user'=>$user,'access_token'=>$token,'token_type'=>'Bearer']]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success'=>true,'message'=>'Logout berhasil']);
    }
}
