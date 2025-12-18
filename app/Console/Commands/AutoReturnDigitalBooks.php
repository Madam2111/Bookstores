<?php

namespace App\Console\Commands;

use App\Models\BorrowRequest;
use App\Services\BorrowService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutoReturnDigitalBooks extends Command
{
    protected $signature = 'books:auto-return-digital';
    protected $description = 'Auto-return expired digital book borrows';

    public function handle(BorrowService $borrowService): int
    {
        $this->info('Auto-returning expired digital books...');
        
        $expiredBorrows = BorrowRequest::where('type', 'digital')
            ->where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->get();

        $count = 0;
        foreach ($expiredBorrows as $borrow) {
            try {
                $borrowService->returnBook($borrow->id);
                $count++;
            } catch (\Exception $e) {
                $this->error("Failed to return borrow {$borrow->id}: {$e->getMessage()}");
            }
        }
        
        $this->info("Auto-returned {$count} digital books.");
        
        return Command::SUCCESS;
    }
}


