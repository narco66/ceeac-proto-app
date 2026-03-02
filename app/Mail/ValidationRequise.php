<?php

namespace App\Mail;

use App\Models\Validation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ValidationRequise extends Mailable
{
    use Queueable, SerializesModels;

    public $validation;

    public function __construct(Validation $validation)
    {
        $this->validation = $validation;
    }

    public function build()
    {
        return $this->subject('Nouvelle validation requise - CEEAC-PROTO-APP')
                    ->view('emails.validation_requise');
    }
}
