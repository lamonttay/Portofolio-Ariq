<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level'];

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('portfolio.skills');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('portfolio.skills');
        });
    }
}
