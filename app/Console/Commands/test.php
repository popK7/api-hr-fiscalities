<?php

namespace App\Console\Commands;

use DateTime;
use App\Models\User;
use Illuminate\Console\Command;
use App\Services\PresenceService;

class test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::find(2);
        $from = new DateTime("2025-10-10");
        $to = new DateTime("2025-11-10");

        $presenceService = new PresenceService($user, $from, $to);

        dd($presenceService->presences());
    }
}
