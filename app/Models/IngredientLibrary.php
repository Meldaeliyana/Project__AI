<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientLibrary extends Model
{
    protected $fillable = ['name', 'benefits', 'good_with', 'avoid_with', 'pregnancy_safe'];
}