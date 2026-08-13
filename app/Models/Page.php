<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['key', 'title', 'content', 'featured_image'];

    /**
     * Get a page by key.
     */
    public static function getByKey(string $key): ?self
    {
        return static::where('key', $key)->first();
    }
}
