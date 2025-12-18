<?php

namespace App\Console\Commands;

use App\Services\FineService;
use Illuminate\Console\Command;

class ProcessOverdueFines extends Command
{
    protected $signature = 'fines:process-overdue';
    protected $description = 'Process overdue fines for active borrows';

    public function handle(FineService $fineService): int
    {
        $this->info('Processing overdue fines...');
        
        $count = $fineService->processOverdueFines();
        
        $this->info("Processed {$count} overdue fines.");
        
        return Command::SUCCESS;
    }
}


