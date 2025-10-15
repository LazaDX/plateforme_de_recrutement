<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\PostuleOffre;

class CandidatureStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $candidature;
    protected $status;

    public function __construct(PostuleOffre $candidature, $status)
    {
        $this->candidature = $candidature;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $subject = $this->status === 'accepte' 
            ? 'Félicitations ! Votre candidature a été acceptée' 
            : 'Mise à jour concernant votre candidature';

        return (new MailMessage)
            ->subject($subject)
            ->markdown('emails.candidature-status', [
                'candidature' => $this->candidature,
                'status' => $this->status
            ]);
    }

    public function toArray($notifiable)
    {
        return [
            'candidature_id' => $this->candidature->id,
            'status' => $this->status,
            'offre' => $this->candidature->offre->nom_enquete,
        ];
    }
}