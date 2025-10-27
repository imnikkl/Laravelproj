<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminNotificationMail extends Mailable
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
     * Construiește mesajul email-ului.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->subject('Formular nou completat de ' . $this->data['name'])
            ->view('emails.admin_notification')
            ->with('data', $this->data);

        // Atașarea imaginilor direct din cerere
        if (!empty($this->data['images'])) {
            foreach ($this->data['images'] as $image) {
                $email->attach($image->getRealPath(), [
                    'as' => $image->getClientOriginalName(),
                    'mime' => $image->getMimeType(),
                ]);
            }
        }

        return $email;
    }
}
