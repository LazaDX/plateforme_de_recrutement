<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostuleOffre;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\CandidatureStatusUpdated; // Nouvelle classe Mailable

class CandidatureMailController extends Controller
{
    /**
     * Mettre à jour le statut d'une candidature et envoyer un email
     */
    public function updateCandidatureStatus(Request $request, $candidatureId)
    {
        $request->validate([
            'status_postule' => 'required|in:en_attente,accepte,rejete'
        ]);

        try {
            // Charger les relations nécessaires
            $candidature = PostuleOffre::with(['enqueteur', 'offre'])->findOrFail($candidatureId);
            $ancienStatut = $candidature->status_postule;
            $nouveauStatut = $request->status_postule;

            $candidature->update([
                'status_postule' => $nouveauStatut
            ]);

            // Envoyer un email seulement si le statut a changé
            if ($ancienStatut !== $nouveauStatut && in_array($nouveauStatut, ['accepte', 'rejete'])) {
                $this->sendStatusEmail($candidature, $nouveauStatut);
            }

            $statusMessages = [
                'accepte' => 'Candidature acceptée avec succès ! Un email a été envoyé au candidat.',
                'rejete' => 'Candidature rejetée. Un email a été envoyé au candidat.',
                'en_attente' => 'Candidature remise en attente.'
            ];

            return response()->json([
                'success' => true,
                'message' => $statusMessages[$nouveauStatut]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour du statut: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut'
            ], 500);
        }
    }

    /**
     * Envoyer un email via Laravel Mail
     */
    private function sendStatusEmail($candidature, $status)
    {
        try {
            // Vérifier que l'enquêteur existe et a un email
            if (!$candidature->enqueteur || !$candidature->enqueteur->email) {
                Log::error('Email non trouvé pour l\'enquêteur ID: ' . $candidature->enqueteur_id);
                return;
            }

            // Envoyer l'email en utilisant la classe Mailable
            Mail::to($candidature->enqueteur->email)
    ->queue(new CandidatureStatusUpdated($candidature, $status));
    
            Log::info('✅ Email envoyé à : ' . $candidature->enqueteur->email);
        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email: ' . $e->getMessage());
        }
    }
}