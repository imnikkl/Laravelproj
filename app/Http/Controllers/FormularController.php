<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminNotificationMail;
use App\Mail\ClientConfirmationMail;

class FormularController extends Controller
{
    /**
     * Afișează formularul către client.
     *
     * @return \Illuminate\View\View
     */
    public function showForm()
    {
        return view('formular');
    }

    /**
     * Procesează formularul și trimite email-urile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submitForm(Request $request)
    {
        // Validarea datelor introduse în formular
        $validatedData = $request->validate([
            'name'                => 'required|string|max:255',
            'email'               => 'required|email',
            'title'               => 'required|string|max:255',
            'description'         => 'required|string',
            'images'              => 'nullable|array|max:3',
            'images.*'            => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone_numbers'       => 'nullable|string|max:255',
            'telegram_contact'    => 'nullable|string|max:255',
            'whatsapp_number'     => 'nullable|string|max:255',
            'viber_contact'       => 'nullable|string|max:255',
        ]);

        // Preluarea imaginilor din cerere
        $images = $request->file('images', []);

        // Adăugarea imaginilor la datele validate
        $validatedData['images'] = $images;

        // Trimiterea email-ului către tine (administrator)
        Mail::to(env('MAIL_FROM_ADDRESS'))->send(new AdminNotificationMail($validatedData));

        // Trimiterea email-ului de confirmare către client
        Mail::to($validatedData['email'])->send(new ClientConfirmationMail($validatedData));

        // Redirecționarea cu mesaj de succes
        return back()->with('success', 'Formularul a fost trimis cu succes! Verificați email-ul pentru confirmare.');
    }
}
