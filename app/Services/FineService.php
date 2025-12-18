<?php

namespace App\Services;

use App\Models\Fine;
use App\Models\BorrowRequest;
use App\Repositories\BorrowRequestRepository;
use App\Repositories\BookRepository;
use Illuminate\Support\Facades\DB;

class FineService
{
    private float $finePerDay;

    public function __construct(
        private BorrowRequestRepository $borrowRepository
    ) {
        $this->finePerDay = (float) config('app.overdue_fine_per_day', 5.00);
    }

    public function calculateFine(BorrowRequest $borrowRequest): float
    {
        if (!$borrowRequest->isOverdue()) {
            return 0;
        }

        $daysOverdue = $borrowRequest->getDaysOverdue();
        return $daysOverdue * $this->finePerDay;
    }

    public function createFine(BorrowRequest $borrowRequest): Fine
    {
        if ($borrowRequest->fine) {
            return $borrowRequest->fine;
        }

        $amount = $this->calculateFine($borrowRequest);
        
        if ($amount <= 0) {
            throw new \Exception('No fine to create');
        }

        return Fine::create([
            'borrow_request_id' => $borrowRequest->id,
            'user_id' => $borrowRequest->user_id,
            'amount' => $amount,
            'days_overdue' => $borrowRequest->getDaysOverdue(),
            'status' => 'pending',
        ]);
    }

    public function processOverdueFines(): int
    {
        $overdueBorrows = $this->borrowRepository->getOverdueBorrows();
        $count = 0;

        foreach ($overdueBorrows as $borrow) {
            if (!$borrow->fine) {
                try {
                    $this->createFine($borrow);
                    $count++;
                } catch (\Exception $e) {
                    // Log error
                    continue;
                }
            }
        }

        return $count;
    }

    public function payFine(Fine $fine): Fine
    {
        if ($fine->status === 'paid') {
            throw new \Exception('Fine already paid');
        }

        return DB::transaction(function () use ($fine) {
            $fine->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            return $fine;
        });
    }
}


