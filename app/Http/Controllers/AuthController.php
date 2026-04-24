<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function store(Request $request){
       $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:4|max:12'
       ]);

       $id = DB::table('users')->insertGetId([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'created_at' => now(),
        'updated_at' => now()
       ]);

       $user = DB::table('users')->where('id', $id)->first();
       

       return response()->json([
        'status' => 'success',
        'message' => 'user created successfully',
        'user' => $user
       
       ], 201);

        
    }

    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:4|max:12'
        ]);
        if(!Auth::attempt($request->only('email', 'password'))){
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid credentials, please try again'
            ], 401);
        }
        $user = auth()->user();
        $token = $user->createToken('login-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'login successfully!',
            'token' => $token
        ], 200);
    }

    public function logout(){
        $user = auth()->user();

        $user->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'logout successfully'
        ], 200);
    }


    public function passwordReset(Request $request){
        $request->validate([
        'email' => 'required|email|exists:users,email',
        ],[
            'email.exists' => 'email is not registered please try again'
        ],[
        'password' => 'required|min:4|max:12'
       ]);

       $user = DB::table('users')->where('email', $request->email)->first();

       if(Hash::check($request->password, $user->password)){
        return response()->json(['message' => 'same password entered, so nothing changed']);
       }
        DB::table('users')->where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'password changed successfully!'
        ], 200);
    }

    public function destroy(Request $request, $id){
        $deleted = DB::table('users')->where('id', $id)->delete();
        if($deleted > 0){
            return response()->json([
                'status' => 'success',
                'message' => $deleted. ' ' .   'user(s) deleted'
            ]);
        }
        else{
             return response()->json([
                'status' => 'error',
                'message' => 'no user found'
            ], 404);
        }
       
        
    }


}
