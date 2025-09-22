<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = ['name','slug','description','price','image','category','stock'];

    public static function booted()
    {
        static::creating(function($p){ 
            if (empty($p->slug)) $p->slug = Str::slug($p->name.'-'.Str::random(6));
        });
    }
}
