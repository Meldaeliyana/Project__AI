<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkincareFaq extends Model
{
    protected $fillable = [
        'topic',
        'keywords',
        'answer',
    ];
}