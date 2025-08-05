<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'sub_heading',
        'description',
        'price',
        'slug',
        'images',
        'documents',
        'status'
    ];

    protected $casts = [
        'images' => 'array',
        'documents' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
