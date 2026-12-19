<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Experience extends Model
{
    protected $fillable = [
        'title',
        'company',
        'period',
        'description',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('portfolio.experiences');
        });

        static::deleted(function () {
            Cache::forget('portfolio.experiences');
        });
    }
}
