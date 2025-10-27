<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClientConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Creează o nouă instanță a mesajului.
     *
     * @param array $data
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Construiește mesajul email-ului de confirmare.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(env('MAIL_FROM_ADDRESS'), 'Autovot')
            ->subject('Confirmare primire formular')
            ->view('emails.client_confirmation')
            ->with('data', $this->data);
    }
}
