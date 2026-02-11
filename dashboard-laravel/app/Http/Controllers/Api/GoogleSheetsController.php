<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GoogleSheetsController extends Controller
{
    public function connect()
    {
        // TODO: Implement Google OAuth flow
        return response()->json(['message' => 'Google Sheets connection flow coming soon']);
    }

    public function index()
    {
        $connections = auth()->guard('api')->user()->googleSheetsConnections()->get();
        return response()->json($connections);
    }

    public function destroy(string $id)
    {
        $connection = auth()->guard('api')->user()->googleSheetsConnections()->findOrFail($id);
        $connection->delete();

        return response()->json(['message' => 'Connection removed successfully']);
    }

    public function sync()
    {
        // TODO: Implement data synchronization
        return response()->json(['message' => 'Sync functionality coming soon']);
    }
}
