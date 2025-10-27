<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConfirmareContactMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Datele validate din formularul de contact.
     *
     * @var array
     */
    public $data;

    /**
     * Creează o nouă instanță a mesajului.
     *
     * @param array $data Datele validate din formular.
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
        return $this->from('autovotm@autovot.md', 'Autovot Contact')
            ->subject('Confirmare primire mesaj - Autovot')
            ->view('emails.confirmare_contact')
            ->with([
                'name'    => $this->data['name'],
                'message' => $this->data['message'],
            ]);
    }
}
