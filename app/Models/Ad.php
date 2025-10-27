<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'company',
        'main_image',
        'additional_images',
        'video',
        'category_id',
        'is_favorite',
        'phone_number',
        'telegram_username',
        'viber_number',
        'whatsapp_number',
        'company_name',
        'user_id' // asigură-te că această coloană există în baza de date
    ];

    /**
     * Relația Many-to-Many cu modelul Page.
     */
    public function pages()
    {
        return $this->belongsToMany(Page::class, 'ad_page');
    }

    /**
     * Relația cu modelul Category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relația cu modelul User (fiecare anunț aparține unui utilizator)
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
