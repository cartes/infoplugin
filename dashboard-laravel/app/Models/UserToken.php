<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserToken extends Model
{
    /** @use HasFactory<\Database\Factories\UserTokenFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'token',
        'name',
        'last_used_at',
        'is_active',
        'expires_at',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
