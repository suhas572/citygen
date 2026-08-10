<?php

namespace App\Console\Commands;

use App\Services\Reports\ReportAgingService;
use Illuminate\Console\Command;

class ProcessReportAgingCommand extends Command
{
    protected $signature = 'citygen:reports:age';

    protected $description = 'Expire reports past lifetime and flag reports due for revalidation';

    public function handle(ReportAgingService $aging): int
    {
        $result = $aging->process();

        $this->info(sprintf(
            'Aging complete: %d expired, %d flagged for revalidation.',
            $result['expired'],
            $result['revalidation_flagged'],
        ));

        return self::SUCCESS;
    }
}
