<?php

namespace App\Services;

use App\Models\Chart;
use App\Models\ChartAnalytic;
use Illuminate\Http\Request;

class AnalyticsService
{
    /**
     * Record a view or interaction for a chart.
     */
    public function recordEvent(Chart $chart, string $type, Request $request)
    {
        $date = now()->toDateString();
        
        $analytics = ChartAnalytic::firstOrCreate(
            [
                'chart_id' => $chart->id,
                'date' => $date,
                'device_type' => $this->getDeviceType($request),
            ],
            [
                'country' => $request->header('cf-ipcountry'),
                'referrer' => $request->header('referer'),
            ]
        );

        if ($type === 'view') {
            $analytics->increment('views');
            $chart->increment('view_count');
        } elseif ($type === 'click') {
            $analytics->increment('clicks');
        } elseif ($type === 'interaction') {
            $analytics->increment('interactions');
        }

        return $analytics;
    }

    /**
     * Get device type from User Agent.
     */
    protected function getDeviceType(Request $request): string
    {
        $userAgent = strtolower($request->header('User-Agent'));

        if (str_contains($userAgent, 'mobile')) {
            return 'mobile';
        } elseif (str_contains($userAgent, 'tablet') || str_contains($userAgent, 'ipad')) {
            return 'tablet';
        }

        return 'desktop';
    }
}
