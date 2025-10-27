<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Permitem atribuirea în masă pentru câmpul 'name'
    protected $fillable = ['name'];
}
