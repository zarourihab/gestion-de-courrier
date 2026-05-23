<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Reaffectation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{
    /* -----------------------------------------------------------------------
     | Colonnes communes à tous les exports
     * -------------------------------------------------------------------- */
    private static array $headers = [
        'N° Ordre',
        'Année',
        'Identifiant',
        'Nom & Prénom / Raison Sociale',
        'CIN',
        'Adresse',
        'Ville',
        'Type de courrier',
        'Type d\'attestation',
        'Impôts concernés',
        'Années concernées',
        'Objet',
        'Remarque',
        'Date de réception',
        'Destination',
        'Unité assignée',
        'Rôle assigné',
        'Statut',
        'Enregistré le',
        'Mis à jour le',
    ];

    /* -----------------------------------------------------------------------
     | Convertit un courrier en ligne CSV
     * -------------------------------------------------------------------- */
    private static function row(Courrier $c): array
    {
        $roleLabels = [
            'chef_service'     => 'Chef de Service',
            'chef_subdivision' => 'Chef de Subdivision',
            'chef_section'     => 'Chef de Section',
            'gestionnaire'     => 'Gestionnaire',
        ];

        return [
            $c->numero_ordre,
            $c->annee,
            $c->identifiant ?? '',
            $c->nom_prenom,
            $c->cin ?? '',
            $c->adresse ?? '',
            $c->ville ?? '',
            $c->type_courrier ?? '',
            $c->type_attestation ?? '',
            is_array($c->impots_concernes)  ? implode(', ', $c->impots_concernes)  : ($c->impots_concernes ?? ''),
            is_array($c->annees_concernees) ? implode(', ', $c->annees_concernees) : ($c->annees_concernees ?? ''),
            $c->objet ?? '',
            $c->remarque ?? '',
            $c->date_reception?->format('d/m/Y') ?? '',
            $c->destination ?? '',
            $c->assigned_unit ?? '',
            isset($c->assigned_role) ? ($roleLabels[$c->assigned_role] ?? $c->assigned_role) : '',
            $c->statusLabel(),
            $c->created_at?->format('d/m/Y H:i') ?? '',
            $c->updated_at?->format('d/m/Y H:i') ?? '',
        ];
    }

    /* -----------------------------------------------------------------------
     | Envoie la réponse CSV au navigateur (téléchargement immédiat)
     * -------------------------------------------------------------------- */
    private function sendCsv(string $filename, array $headers, array $rows)
    {
        $callback = function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');

            // BOM UTF-8 pour que Excel reconnaisse les accents
            fwrite($file, "\xEF\xBB\xBF");

            // En-têtes
            fputcsv($file, $headers, ';');

            // Données
            foreach ($rows as $row) {
                fputcsv($file, $row, ';');
            }

            fclose($file);
        };

        $safeName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $filename);

        return response()->stream($callback, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $safeName . '.csv"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ]);
    }

    /* ===================================================================== */
    /* EXPORT GÉNÉRAL — Accueil / Admin : TOUS les courriers (avec filtres)  */
    /* ===================================================================== */
    public function exportGeneral(Request $request)
    {
        $query = Courrier::orderBy('annee', 'desc')->orderBy('numero_ordre', 'desc');

        // Filtre dates
        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
        }
        // Filtre type
        if ($request->filled('type_courrier')) {
            $query->where('type_courrier', $request->type_courrier);
        }
        // Filtre statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $courriers = $query->get();
        $rows      = $courriers->map(fn($c) => self::row($c))->all();

        $date = now()->format('Ymd_His');
        return $this->sendCsv("Export_General_Courriers_{$date}", self::$headers, $rows);
    }

    /* ===================================================================== */
    /* EXPORT CHEF — Courriers assignés à son rôle + unité (avec filtres)    */
    /* ===================================================================== */
    public function exportChef(Request $request)
    {
        $user = Auth::user();
        if (!$user) { abort(403); }

        $role  = $user->role;
        $unite = $user->unite;

        $query = Courrier::where('assigned_role', $role)
            ->where(function ($q) use ($unite) {
                $q->whereNull('assigned_unit');
                if ($unite) { $q->orWhere('assigned_unit', $unite); }
            })
            ->orderBy('annee', 'desc')->orderBy('numero_ordre', 'desc');

        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
        }
        if ($request->filled('type_courrier')) {
            $query->where('type_courrier', $request->type_courrier);
        }

        $courriers = $query->get();
        $rows      = $courriers->map(fn($c) => self::row($c))->all();

        $roleLabels = ['chef_service'=>'ChefService','chef_subdivision'=>'ChefSubdivision','chef_section'=>'ChefSection'];
        $label = $roleLabels[$role] ?? $role;
        $date  = now()->format('Ymd_His');

        return $this->sendCsv("Export_{$label}_{$date}", self::$headers, $rows);
    }

    /* ===================================================================== */
    /* EXPORT GESTIONNAIRE — Ses courriers (avec filtres)                    */
    /* ===================================================================== */
    public function exportGestionnaire(Request $request)
    {
        $user = Auth::user();
        if (!$user) { abort(403); }

        $query = Courrier::where('assigned_role', 'gestionnaire')
            ->where(function ($q) use ($user) {
                $q->whereNull('assigned_unit');
                if ($user->unite) { $q->orWhere('assigned_unit', $user->unite); }
            })
            ->orderBy('annee', 'desc')->orderBy('numero_ordre', 'desc');

        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
        }
        if ($request->filled('type_courrier')) {
            $query->where('type_courrier', $request->type_courrier);
        }

        $courriers = $query->get();
        $rows = $courriers->map(fn($c) => self::row($c))->all();
        $date = now()->format('Ymd_His');

        return $this->sendCsv("Export_Gestionnaire_{$date}", self::$headers, $rows);
    }

    /* ===================================================================== */
    /* EXPORT PAR STATUT — Filtré (reaffecte / traite / rejete / retrait)    */
    /* ===================================================================== */
    public function exportByStatus(Request $request)
    {
        $status = $request->query('status', 'all');
        $annee  = $request->query('annee');

        $query = Courrier::orderBy('annee', 'desc')->orderBy('numero_ordre', 'desc');

        if ($status !== 'all') {
            $query->where('status', $status);
        }
        if ($annee) {
            $query->where('annee', $annee);
        }

        $courriers = $query->get();
        $rows      = $courriers->map(fn($c) => self::row($c))->all();

        $statusLabels = [
            'en_attente'        => 'EnAttente',
            'recu_subdivision'  => 'RecuSubdivision',
            'reaffecte'         => 'Reaffecte',
            'recu_gestionnaire' => 'RecuGestionnaire',
            'traite'            => 'Traite',
            'rejete'            => 'Rejete',
            'retrait'           => 'Archive',
            'all'               => 'Tous',
        ];
        $label = $statusLabels[$status] ?? $status;
        $date  = now()->format('Ymd_His');

        return $this->sendCsv("Export_{$label}_{$date}", self::$headers, $rows);
    }

    /* ===================================================================== */
    /* EXPORT ADMIN PANEL — Tous les courriers (depuis admin dashboard)       */
    /* ===================================================================== */
    public function exportAdmin()
    {
        // Disponible uniquement pour les sessions admin
        if (!session('admin_logged_in') && !Auth::check()) {
            abort(403);
        }

        $courriers = Courrier::with(['reaffectations', 'traitements'])
                             ->orderBy('annee', 'desc')
                             ->orderBy('numero_ordre', 'desc')
                             ->get();

        // Headers enrichis pour l'admin (avec historique réaffectations)
        $adminHeaders = array_merge(self::$headers, [
            'Nombre de réaffectations',
            'Dernière réaffectation',
            'Réaffecté par',
        ]);

        $rows = $courriers->map(function (Courrier $c) {
            $base       = self::row($c);
            $reaffs     = $c->reaffectations;
            $lastReaff  = $reaffs->last();

            return array_merge($base, [
                $reaffs->count(),
                $lastReaff?->nouvelle_affectation ?? '',
                $lastReaff?->reaffecte_par ?? '',
            ]);
        })->all();

        $date = now()->format('Ymd_His');
        return $this->sendCsv("Export_Admin_Complet_{$date}", $adminHeaders, $rows);
    }
}
