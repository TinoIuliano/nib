<?php

namespace App\Console\Commands;

use App\Support\ConsentLogger;
use Illuminate\Console\Command;

class PurgeConsentLogs extends Command
{
    protected $signature = 'consents:purge';

    protected $description = 'Elimina le prove di consenso scadute e le copie dei testi legali non più referenziate';

    public function handle(): int
    {
        [$logs, $snapshots] = ConsentLogger::purgeExpired();

        $this->info("Prove eliminate: {$logs}; copie dei testi eliminate: {$snapshots}.");

        return self::SUCCESS;
    }
}
