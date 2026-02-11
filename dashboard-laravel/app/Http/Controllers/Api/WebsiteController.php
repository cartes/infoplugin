<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserWebsite;
use Illuminate\Support\Str;

class WebsiteController extends Controller
{
    public function index()
    {
        $websites = auth()->guard('api')->user()->websites()->get();
        return response()->json($websites);
    }

    public function store(Request $request)
    {
        $request->validate([
            'website_url' => 'required|url',
            'website_name' => 'required|string|max:255',
        ]);

        $website = auth()->guard('api')->user()->websites()->create([
            'website_url' => $request->website_url,
            'website_name' => $request->website_name,
            'api_key' => Str::random(32),
            'is_verified' => false,
        ]);

        return response()->json([
            'message' => 'Website registered successfully',
            'website' => $website
        ], 201);
    }

    public function destroy(string $id)
    {
        $website = auth()->guard('api')->user()->websites()->findOrFail($id);
        $website->delete();

        return response()->json(['message' => 'Website removed successfully']);
    }
}
