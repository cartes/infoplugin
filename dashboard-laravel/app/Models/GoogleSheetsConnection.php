<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GoogleSheetsConnection extends Model
{
    /** @use HasFactory<\Database\Factories\GoogleSheetsConnectionFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sheets_id',
        'sheets_name',
        'access_token',
        'refresh_token',
        'is_active',
        'last_synced_at',
        'expires_at',
    ];

    protected $casts = [
        'last_synced_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
