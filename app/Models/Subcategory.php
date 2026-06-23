<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'image',
        'description',
        'status'
    ];

    // relationship
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}