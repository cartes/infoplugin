<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chart;

class AnalyticsController extends Controller
{
    public function chartAnalytics(string $id)
    {
        $chart = auth()->guard('api')->user()->charts()->findOrFail($id);
        
        $analytics = $chart->analytics()->orderBy('date', 'desc')->get();

        return response()->json([
            'chart_id' => $chart->id,
            'analytics' => $analytics
        ]);
    }

    public function dashboard()
    {
        $user = auth()->guard('api')->user();
        $totalCharts = $user->charts()->count();
        $totalViews = $user->charts()->sum('view_count');

        return response()->json([
            'total_charts' => $totalCharts,
            'total_views' => $totalViews,
            // Add more aggregated data as needed
        ]);
    }

    public function export()
    {
        // TODO: Implement CSV/JSON export
        return response()->json(['message' => 'Export functionality coming soon']);
    }
}
