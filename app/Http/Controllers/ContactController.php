<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ConfirmareContactMail;

class ContactController extends Controller
{
    /**
     * Procesează trimiterea formularului de contact.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submit(Request $request)
    {
        // **1. Validarea datelor introduse în formular**
        $validatedData = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        // **2. Trimiterea email-ului către tine (autovotm@autovot.md)**
        Mail::send([], [], function ($message) use ($validatedData) {
            $message->to('autovotm@autovot.md')
                ->subject('Mesaj de contact de la ' . $validatedData['name'])
                ->from($validatedData['email'], $validatedData['name'])
                ->html(
                    "<p>Ați primit un mesaj nou de la formularul de contact:</p>" .
                    "<p><strong>Nume:</strong> {$validatedData['name']}</p>" .
                    "<p><strong>Email:</strong> {$validatedData['email']}</p>" .
                    "<p><strong>Mesaj:</strong><br>{$validatedData['message']}</p>"
                );
        });

        // **3. Trimiterea email-ului de confirmare către utilizator**
        Mail::to($validatedData['email'])->send(new ConfirmareContactMail($validatedData));

        // **4. Redirecționarea către pagina anterioară cu un mesaj de succes**
        return back()->with('success', 'Mesajul dvs. a fost trimis cu succes!');
    }
}
