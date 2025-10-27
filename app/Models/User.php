<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Cashier\Billable; // Importăm Billable pentru Stripe

class User extends Authenticatable
{
    use HasFactory, Notifiable, Billable; // Adăugăm Billable pentru gestionarea plăților Stripe

    /**
     * Atributele care pot fi asignate în mod masiv.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'slug', // Adăugăm 'slug' pentru asignare
        'free_ads_remaining', // Număr de anunțuri gratuite rămase
    ];

    /**
     * Atributele care trebuie ascunse la serializare.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atributele care ar trebui să fie castate.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relația dintre User și Ad.
     * Un utilizator poate avea multe anunțuri.
     */
    public function ads()
    {
        return $this->hasMany(Ad::class, 'user_id');
    }

    /**
     * Relația dintre User și Payment.
     * Un utilizator poate avea multe plăți.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id');
    }

    /**
     * Boot method pentru generarea automată a slug-ului.
     */
    protected static function boot()
    {
        parent::boot();

        // Generare slug la crearea utilizatorului
        static::creating(function ($user) {
            $user->slug = $user->slug ?: Str::slug($user->name . '-' . uniqid());
        });

        // Actualizare slug dacă numele se modifică
        static::updating(function ($user) {
            if ($user->isDirty('name')) {
                $user->slug = Str::slug($user->name . '-' . uniqid());
            }
        });
    }

    /**
     * Metodă pentru verificarea anunțurilor gratuite rămase.
     * Returnează true dacă utilizatorul poate publica gratuit.
     */
    public function canPostFreeAd()
    {
        return $this->free_ads_remaining > 0;
    }

    /**
     * Metodă pentru reducerea numărului de anunțuri gratuite rămase.
     */
    public function decrementFreeAds()
    {
        if ($this->free_ads_remaining > 0) {
            $this->decrement('free_ads_remaining');
        }
    }

    /**
     * Metodă pentru crearea unei intenții de plată Stripe.
     */
    public function createPaymentIntent($amount, $currency = 'usd')
    {
        return $this->createSetupIntent([
            'amount' => $amount,
            'currency' => $currency,
        ]);
    }
}
