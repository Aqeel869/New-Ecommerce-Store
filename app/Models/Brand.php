<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'logo',
        'website',
        'country',
        'founded_year',
        'status'
    ];
}