<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Demande;
use App\Models\Fonctionnaire;
use App\Models\AyantDroit;
use App\Models\NotificationApp;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $fonctionnaire = $user->fonctionnaire;
        $isAdmin = $user->hasAnyRole(['admin', 'chef_service', 'agent_protocole', 'directeur_protocole', 'secretaire_general']);

        // Statistiques globales : réservées aux rôles de supervision
        $stats = $isAdmin ? [
            'total_demandes'    => Demande::count(),
            'demandes_en_cours' => Demande::whereIn('statut', ['soumise', 'en_cours'])->count(),
            'demandes_validees' => Demande::where('statut', 'validee')->count(),
            'demandes_rejetees' => Demande::where('statut', 'rejetee')->count(),
        ] : [];

        // Statistiques pour le fonctionnaire connecté
        $mesStats = [];
        if ($fonctionnaire) {
            $mesStats = [
                'mes_demandes' => Demande::where('fonctionnaire_id', $fonctionnaire->id)->count(),
                'mes_demandes_en_cours' => Demande::where('fonctionnaire_id', $fonctionnaire->id)
                    ->whereIn('statut', ['soumise', 'en_cours'])->count(),
                'mes_demandes_validees' => Demande::where('fonctionnaire_id', $fonctionnaire->id)
                    ->where('statut', 'validee')->count(),
                'mes_demandes_rejetees' => Demande::where('fonctionnaire_id', $fonctionnaire->id)
                    ->where('statut', 'rejetee')->count(),
            ];
        }

        // Demandes récentes (superviseurs) — fonctionnaires voient leurs propres demandes via $mesDemandesRecentes
        $demandesRecentes = $isAdmin
            ? Demande::with(['fonctionnaire', 'ayantsDroit'])->orderBy('created_at', 'desc')->take(5)->get()
            : collect();

        // Mes demandes récentes (fonctionnaire)
        $mesDemandesRecentes = collect();
        if ($fonctionnaire) {
            $mesDemandesRecentes = Demande::where('fonctionnaire_id', $fonctionnaire->id)
                ->with(['fonctionnaire', 'ayantsDroit'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        }

        // Notifications non lues
        $notificationsNonLues = NotificationApp::where('utilisateur_id', $user->id)
            ->where('lu', false)
            ->orderBy('date_envoi', 'desc')
            ->take(5)
            ->get();

        // Graphiques (superviseurs uniquement pour éviter la divulgation d'info)
        $statsParType = $isAdmin
            ? Demande::selectRaw('type_demande, COUNT(*) as count')->groupBy('type_demande')->get()
            : collect();

        $monthExpr = DB::getDriverName() === 'sqlite'
            ? "CAST(strftime('%m', created_at) AS INTEGER)"
            : 'MONTH(created_at)';
        $statsParMois = $isAdmin
            ? Demande::selectRaw("$monthExpr as mois, COUNT(*) as count")
                ->whereYear('created_at', date('Y'))
                ->groupBy('mois')
                ->orderBy('mois')
                ->get()
            : collect();

        return view('dashboard', compact(
            'stats',
            'mesStats',
            'demandesRecentes',
            'mesDemandesRecentes',
            'notificationsNonLues',
            'statsParType',
            'statsParMois',
            'fonctionnaire'
        ));
    }
}
