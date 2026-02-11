<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserToken;
use Illuminate\Support\Str;

class TokenController extends Controller
{
    public function index()
    {
        $tokens = auth()->guard('api')->user()->tokens()->get();
        return response()->json($tokens);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $tokenStr = Str::random(40);

        $token = auth()->guard('api')->user()->tokens()->create([
            'name' => $request->name,
            'token' => hash('sha256', $tokenStr),
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Token created successfully',
            'token' => $tokenStr, // Return plain token only once
            'data' => $token
        ], 201);
    }

    public function destroy(string $id)
    {
        $token = auth()->guard('api')->user()->tokens()->findOrFail($id);
        $token->delete();

        return response()->json(['message' => 'Token revoked successfully']);
    }
}
