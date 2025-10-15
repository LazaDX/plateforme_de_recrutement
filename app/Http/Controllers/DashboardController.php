<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;
use App\Models\PostuleOffre;
use App\Models\Enqueteur;
use Carbon\Carbon;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {

        

        Offre::where('date_limite', '<=', now())
            ->where('status_offre', '!=', 'fermer')
            ->update(['status_offre' => 'fermer']);
        
        $candidatures_count = PostuleOffre::count();
        $enqueteurs_count = Enqueteur::count();

        $taux_conversion = $enqueteurs_count > 0 
        ? round(($candidatures_count / $enqueteurs_count) * 100, 2) 
        : 0;

        $candidatures_mois_precedent = PostuleOffre::where('created_at', '>=', now()->subMonth()->startOfMonth())
            ->where('created_at', '<', now()->startOfMonth())
            ->count();
        $enqueteurs_mois_precedent = Enqueteur::where('created_at', '>=', now()->subMonth()->startOfMonth())
            ->where('created_at', '<', now()->startOfMonth())
            ->count();
        $taux_conversion_precedent = $enqueteurs_mois_precedent > 0 
            ? round(($candidatures_mois_precedent / $enqueteurs_mois_precedent) * 100, 2) 
            : 0;
        $difference_taux = round($taux_conversion - $taux_conversion_precedent, 2);

        $stats = [
            'offres_count' => Offre::count(),
            'offres_qui_expirent' => Offre::where('date_limite', '<=', now()->addDays(7))
                ->where('date_limite', '>', now())
                ->where('status_offre', '!=', 'fermer')
                ->count(),
            'candidatures_count' => PostuleOffre::count(),
            'candidatures_cette_semaine' => PostuleOffre::where('created_at', '>=', now()->subWeek())->count(),
            'enqueteurs_count' => Enqueteur::count(),
            'nouveaux_enqueteurs' => Enqueteur::where('created_at', '>=', now()->startOfMonth())->count(),
            'taux_de_conversion' => $taux_conversion,
            'taux_de_conversion_difference' => $difference_taux,
        ];

       

        // Offres expirant bientôt (7 prochains jours ou déjà passées)
        $offres_expirant_bientot = Offre::where('date_limite', '<=', now()->addDays(7))
            ->where('date_limite', '>', now())
            ->where('status_offre', '!=', 'fermer')
            ->orderBy('date_limite')
            ->take(5)
            ->get();

        // Pour Chart.js (7 derniers jours)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d/m');
            $chartData[] = PostuleOffre::whereDate('created_at', $date)->count();
        }

        $recentActivities = [];

        $candidatures_aujourd_hui = PostuleOffre::whereDate('created_at', Carbon::today())->count();
        if ($candidatures_aujourd_hui > 0) {
            $recentActivities[] = "$candidatures_aujourd_hui nouvelle(s) candidature(s) reçue(s) aujourd'hui";
        }

        $offres_semaine = Offre::where('created_at', '>=', Carbon::now()->subWeek())->count();
        if ($offres_semaine > 0) {
            $recentActivities[] = "$offres_semaine offre(s) publiée(s) cette semaine";
        }

        $offres_expirant = Offre::where('date_limite', '<=', Carbon::now()->addDays(7))
            ->where('date_limite', '>', Carbon::now())
            ->where('status_offre', '!=', 'fermer')
            ->get();
        foreach ($offres_expirant as $offre) {
            $days_left = Carbon::now()->diffInDays($offre->date_limite);
            $recentActivities[] = "L'offre '{$offre->nom_enquete}' expire dans $days_left jour(s)";
        }

        $nouveaux_enqueteurs = Enqueteur::where('created_at', '>=', Carbon::now()->subDays(7))
            ->get();
        foreach ($nouveaux_enqueteurs as $enqueteur) {
            $recentActivities[] = "Nouvel enquêteur inscrit : {$enqueteur->nom} {$enqueteur->prenom}";
        }


        $recentActivities = array_slice($recentActivities, 0, 7);

        return view('backOffice.pages.dashboard', compact(
            'stats',
            'recentActivities',
            'offres_expirant_bientot',
            'chartLabels',
            'chartData'
        ));
    }
}
