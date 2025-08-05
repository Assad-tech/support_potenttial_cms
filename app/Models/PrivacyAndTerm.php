<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyAndTerm extends Model
{
    protected $table = 'privacy_and_terms';

    protected $fillable = [
        'type',
        'heading',
        'content',
    ];
}
