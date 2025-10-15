<?php

namespace App\Mail;

use App\Models\PostuleOffre;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CandidatureStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $candidature;
    public $status;

    /**
     * Create a new message instance.
     */
    public function __construct(PostuleOffre $candidature, $status)
    {
        $this->candidature = $candidature;
        $this->status = $status;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->getEmailSubjectByStatus($this->status);

        return $this->view('emails.candidature_status')
                    ->subject($subject)
                    ->with([
                        'nom' => $this->candidature->enqueteur->nom,
                        'offre' => $this->candidature->offre->nom_enquete,
                        'date' => Carbon::now()->format('d/m/Y'),
                        'status' => $this->status,
                    ]);
    }

    /**
     * Obtenir le sujet de l'email selon le statut
     */
    private function getEmailSubjectByStatus($status)
    {
        $subjects = [
            'accepte' => 'Félicitations ! Votre candidature a été acceptée',
            'rejete' => 'Mise à jour concernant votre candidature',
        ];

        return $subjects[$status] ?? 'Mise à jour de votre candidature';
    }
}