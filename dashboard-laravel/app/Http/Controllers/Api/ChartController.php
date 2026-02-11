<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chart;
use Illuminate\Http\Request;
use App\Http\Requests\StoreChartRequest;
use App\Http\Requests\UpdateChartRequest;
use App\Services\AnalyticsService;

class ChartController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->guard('api')->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $charts = $user->charts()->latest()->paginate(10);
        return response()->json($charts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChartRequest $request)
    {
        $chart = auth()->guard('api')->user()->charts()->create($request->validated());

        return response()->json([
            'message' => 'Chart created successfully',
            'chart' => $chart
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $chart = auth()->guard('api')->user()->charts()->findOrFail($id);
        return response()->json($chart);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChartRequest $request, string $id)
    {
        $chart = auth()->guard('api')->user()->charts()->findOrFail($id);
        $chart->update($request->validated());

        return response()->json([
            'message' => 'Chart updated successfully',
            'chart' => $chart
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $chart = auth()->guard('api')->user()->charts()->findOrFail($id);
        $chart->delete();

        return response()->json([
            'message' => 'Chart deleted successfully'
        ]);
    }

    /**
     * Publish the specified resource.
     */
    public function publish(string $id)
    {
        $chart = auth()->guard('api')->user()->charts()->findOrFail($id);
        
        // Simple embed code generation logic
        $embedCode = sprintf('<div id="infopress-chart-%d"></div><script src="%s/api/charts/%d/embed.js"></script>', 
            $chart->id, config('app.url'), $chart->id);

        $chart->update([
            'is_published' => true,
            'embed_code' => $embedCode
        ]);

        return response()->json([
            'message' => 'Chart published successfully',
            'embed_code' => $embedCode
        ]);
    }

    /**
     * Get embed data for the specified resource.
     */
    public function embed(Request $request, string $id)
    {
        $chart = Chart::where('is_published', true)->findOrFail($id);
        
        // Record view using AnalyticsService
        $this->analyticsService->recordEvent($chart, 'view', $request);

        // Minimal Embed Script for Verification
        $js = sprintf(
            "(function() {
                var container = document.getElementById('infopress-chart-%d');
                if (container) {
                    container.innerHTML = '<div style=\"padding: 20px; background: #f0fdfa; color: #0f766e; border-radius: 8px; border: 1px solid #14b8a6; font-family: sans-serif;\">' +
                        '<h3 style=\"margin: 0 0 10px 0;\">InfoPress Connected! 🚀</h3>' +
                        '<p style=\"margin: 0;\">Displaying Chart: <strong>%s</strong></p>' +
                        '<small style=\"display: block; margin-top: 10px; opacity: 0.8;\">Real rendering will be implemented in Phase 8.</small>' +
                        '</div>';
                }
            })();",
            $chart->id,
            addslashes($chart->title)
        );

        return response($js)->header('Content-Type', 'application/javascript');
    }
}
