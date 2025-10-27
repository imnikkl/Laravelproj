<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    // Definește câmpurile care pot fi atribuite în masă
    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Relația Many-to-Many cu modelul Ad.
     */
    public function ads()
    {
        return $this->belongsToMany(Ad::class, 'ad_page');
    }
}
