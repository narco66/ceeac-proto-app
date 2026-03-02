<?php

namespace App\Mail;

use App\Models\Demande;
use App\Models\Validation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DemandeRejetee extends Mailable
{
    use Queueable, SerializesModels;

    public $demande;
    public $validation;

    public function __construct(Demande $demande, Validation $validation)
    {
        $this->demande = $demande;
        $this->validation = $validation;
    }

    public function build()
    {
        return $this->subject('Demande rejetée - CEEAC-PROTO-APP')
                    ->view('emails.demande_rejetee');
    }
}
