<?php

namespace App\Services;

use App\Models\Chart;
use Illuminate\Support\Str;

class ChartService
{
    /**
     * Generate a unique embed code for a chart.
     */
    public function generateEmbedCode(Chart $chart): string
    {
        $baseUrl = config('app.url');
        return sprintf(
            '<div id="infopress-chart-%d" data-chart-id="%d"></div><script src="%s/api/charts/%d/embed.js"></script>',
            $chart->id,
            $chart->id,
            $baseUrl,
            $chart->id
        );
    }

    /**
     * Validate chart configuration.
     */
    public function validateConfig(array $config): bool
    {
        // Add logic to validate the JSON configuration structure
        return isset($config['type']) && isset($config['data']);
    }
}
