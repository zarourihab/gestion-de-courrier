<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Courrier;
use App\Models\User;
use App\Notifications\CourrierNotification;
use Carbon\Carbon;

class CheckCourriersDelay extends Command
{
    protected $signature = 'courriers:check-delay';

    protected $description = 'Check delayed courriers';

    public function handle()
    {
        $daysLimit = 5; // X jours

        $courriers = Courrier::where('statut', '!=', 'Traité')
            ->where('created_at', '<', Carbon::now()->subDays($daysLimit))
            ->get();

        $users = User::all();

        foreach ($courriers as $courrier) {
            foreach ($users as $user) {
                $user->notify(new CourrierNotification(
                    $courrier,
                    'Courrier en retard (plus de ' . $daysLimit . ' jours)'
                ));
            }
        }

        $this->info('Notifications envoyées');
    }
}