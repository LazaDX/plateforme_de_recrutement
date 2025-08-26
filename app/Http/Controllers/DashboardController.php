<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;
use App\Models\PostuleOffre;
use App\Models\Enqueteur;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats globales
        $stats = [
            'offres_count' => Offre::count(),
            'offres_qui_expirent' => Offre::where('date_limite', '<=', now()->addDays(7))->count(),
            'candidatures_count' => PostuleOffre::count(),
            'candidatures_cette_semaine' => PostuleOffre::where('created_at', '>=', now()->subWeek())->count(),
            'enqueteurs_count' => Enqueteur::count(),
            'nouveaux_enqueteurs' => Enqueteur::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        // Activité d'aujourd'hui
        $candidaturesAujourdHui = PostuleOffre::whereDate('created_at', Carbon::today())->count();
        $offresAujourdHui = Offre::whereDate('created_at', Carbon::today())->count();
        $enqueteursAujourdHui = Enqueteur::whereDate('created_at', Carbon::today())->count();

        $recentActivities = [];
        if ($candidaturesAujourdHui > 0) {
            $recentActivities[] = $candidaturesAujourdHui . ' nouvelles candidatures reçues aujourd\'hui';
        }
        if ($offresAujourdHui > 0) {
            $recentActivities[] = $offresAujourdHui . ' nouvelles offres publiées aujourd\'hui';
        }
        if ($enqueteursAujourdHui > 0) {
            $recentActivities[] = $enqueteursAujourdHui . ' nouvel(s) enquêteur(s) inscrit(s) aujourd\'hui';
        }
        if (empty($recentActivities)) {
            $recentActivities[] = 'Aucune activité aujourd\'hui';
        }

        // Offres expirant bientôt (7 prochains jours ou déjà passées)
        $offres_expirant_bientot = Offre::where('date_limite', '<=', now()->addDays(7))
            ->orderBy('date_limite')
            ->take(3)
            ->get();

        // Pour Chart.js (7 derniers jours)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d/m');
            $chartData[] = PostuleOffre::whereDate('created_at', $date)->count();
        }

        return view('backOffice.pages.dashboard', compact(
            'stats',
            'recentActivities',
            'offres_expirant_bientot',
            'chartLabels',
            'chartData'
        ));
    }
}
