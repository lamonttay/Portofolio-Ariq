<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('portfolio.categories');
            \Illuminate\Support\Facades\Cache::forget('portfolio.featured');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('portfolio.categories');
            \Illuminate\Support\Facades\Cache::forget('portfolio.featured');
        });
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
