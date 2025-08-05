<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banners';

    protected $fillable = [
        'page',
        'banner',
        'banner_description',
        'banner_link',
        'link_text',
    ];
}
