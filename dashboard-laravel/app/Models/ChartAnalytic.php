<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChartAnalytic extends Model
{
    /** @use HasFactory<\Database\Factories\ChartAnalyticFactory> */
    use HasFactory;

    protected $fillable = [
        'chart_id',
        'date',
        'views',
        'clicks',
        'interactions',
        'device_type',
        'country',
        'referrer',
    ];

    protected $casts = [
        'date' => 'date',
        'views' => 'integer',
        'clicks' => 'integer',
        'interactions' => 'integer',
    ];

    public function chart()
    {
        return $this->belongsTo(Chart::class);
    }
}
