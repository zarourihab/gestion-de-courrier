<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function data()
    {
        // 📊 Courriers par mois
        $courriersParMois = DB::table('courriers')
            ->selectRaw('MONTH(date_reception) as mois, COUNT(*) as total')
            ->groupBy('mois')
            ->pluck('total', 'mois');

        $dataMois = array_fill(0, 12, 0);

        foreach ($courriersParMois as $mois => $total) {
            $dataMois[$mois - 1] = $total;
        }

        // 🥧 Répartition par type
        $courriersParType = DB::table('courriers')
            ->select('type', DB::raw('COUNT(*) as total'))
            ->groupBy('type')
            ->get();

        return response()->json([
            'mois' => $dataMois,
            'types_labels' => $courriersParType->pluck('type'),
            'types_data' => $courriersParType->pluck('total'),
        ]);
    }
}