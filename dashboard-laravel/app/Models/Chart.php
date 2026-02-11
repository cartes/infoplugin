<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Chart extends Model
{
    /** @use HasFactory<\Database\Factories\ChartFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'type',
        'data_source',
        'google_sheets_id',
        'google_sheets_range',
        'chart_config',
        'thumbnail_url',
        'is_published',
        'embed_code',
        'view_count',
    ];

    protected $casts = [
        'chart_config' => 'json',
        'is_published' => 'boolean',
        'view_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function analytics()
    {
        return $this->hasMany(ChartAnalytic::class);
    }
}
