<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{
    public function createProduct(Request $request){
        $user = auth()->user();
        if(!$user){
            return response()->json([
                'message' => 'please login first'
            ], 401);
        }
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0'
        ]);

        $id = DB::table('products')->insertGetId([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $product = DB::table('products')->where('id', $id)->first();

        return response()->json([
            'status' => 'success',
            'message' => 'product created successfully',
            'product' => $product
        ], 201);
    }
}
