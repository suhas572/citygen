<?php

namespace App\Console\Commands;

use App\Jobs\HeartbeatJob;
use Illuminate\Console\Command;

class HeartbeatCommand extends Command
{
    protected $signature = 'citygen:heartbeat';

    protected $description = 'Dispatch a queue heartbeat job for scheduler verification';

    public function handle(): int
    {
        HeartbeatJob::dispatch();

        $this->info('Heartbeat job dispatched.');

        return self::SUCCESS;
    }
}
