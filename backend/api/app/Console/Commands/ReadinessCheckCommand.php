<?php

namespace App\Console\Commands;

use App\Services\Platform\ProductionReadinessService;
use Illuminate\Console\Command;

class ReadinessCheckCommand extends Command
{
    protected $signature = 'citygen:readiness-check {--json : Output results as JSON}';

    protected $description = 'Verify production readiness (env, database, cache, queue, storage)';

    public function handle(ProductionReadinessService $readiness): int
    {
        $checks = $readiness->checks();

        if ($this->option('json')) {
            $this->line(json_encode([
                'ready' => $readiness->isReady(),
                'checks' => $checks,
            ], JSON_PRETTY_PRINT));

            return $readiness->isReady() ? self::SUCCESS : self::FAILURE;
        }

        foreach ($checks as $check) {
            $label = str_pad($check['name'], 14);
            $status = strtoupper($check['status']);
            $detail = $check['detail'] ?? '';
            $this->line(sprintf('%s %s %s', $label, $status, $detail));
        }

        if ($readiness->isReady()) {
            $this->info('Production readiness: OK');

            return self::SUCCESS;
        }

        $this->error('Production readiness: FAILED');

        return self::FAILURE;
    }
}
