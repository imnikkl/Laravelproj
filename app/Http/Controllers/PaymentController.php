<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function checkout(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        // Suma în cenți, exemplu: 500 = 5.00 USD, aici 50 = 0.50 USD (modifică după necesitate)
        $amount = 50; // 10.00 USD de exemplu

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Adăugare anunț',
                    ],
                    'unit_amount' => $amount,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payment.cancel'),
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('info', 'Trebuie să fii autentificat pentru a procesa plata.');
        }

        // Cresterea numarului de anunturi disponibile cu 1
        $user->free_ads_remaining += 1;
        $user->save();

        // Înregistrarea plății în tabelul payments
        // Presupunem că această plată a fost de 10.00 USD (1000 cenți) și a reușit
        Payment::create([
            'user_id' => $user->id,
            'amount' => 1000, // 10.00 USD în cenți
            'currency' => 'usd',
            'status' => 'succeeded',
            'stripe_payment_id' => $request->get('session_id'), // ID-ul sesiunii Stripe
        ]);

        return view('payment.success')->with('success', 'Plata a fost procesată cu succes! Acum ai un anunț suplimentar.');
    }

    public function cancel(Request $request)
    {
        return view('payment.cancel')->with('info', 'Plata a fost anulată. Poți încerca din nou.');
    }
}
