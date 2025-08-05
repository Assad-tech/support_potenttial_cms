<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerComplaint extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'address',
        'phone',
        'email',
        'summary',
    ];
}
