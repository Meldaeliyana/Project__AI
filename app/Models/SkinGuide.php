<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkinGuide extends Model
{
    protected $fillable = [
        'skin_type',
        'keywords',
        'characteristics',
        'care_tips',
    ];
}