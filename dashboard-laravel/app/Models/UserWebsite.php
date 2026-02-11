<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserWebsite extends Model
{
    /** @use HasFactory<\Database\Factories\UserWebsiteFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'website_url',
        'website_name',
        'api_key',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
