<?php

namespace App\Services;

use App\Models\User;
use App\Models\Book;
use App\Models\BorrowRequest;
use App\Repositories\BorrowRequestRepository;
use App\Repositories\BookRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BorrowService
{
    public function __construct(
        private BorrowRequestRepository $borrowRepository,
        private BookRepository $bookRepository
    ) {}

    public function borrowDigitalBook(User $user, int $bookId, string $format = 'pdf'): BorrowRequest
    {
        $book = $this->bookRepository->findById($bookId);
        
        if (!$book || !$book->is_digital_available) {
            throw new \Exception('Book not available for digital borrowing');
        }

        $digitalCopy = $book->availableDigitalCopy($format);
        if (!$digitalCopy) {
            throw new \Exception('Digital copy not available');
        }

        $activeBorrows = $this->borrowRepository->getActiveBorrows($user);
        $maxBorrows = $user->hasActiveMembership() 
            ? $user->membership->getPlanBenefits()['max_borrows'] 
            : 3;

        if ($activeBorrows->count() >= $maxBorrows) {
            throw new \Exception('Maximum borrow limit reached');
        }

        $existingBorrow = BorrowRequest::where('user_id', $user->id)
            ->where('book_id', $bookId)
            ->where('type', 'digital')
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existingBorrow) {
            throw new \Exception('You already have an active borrow request for this book');
        }

        $borrowDays = $user->hasActiveMembership() 
            ? $user->membership->getPlanBenefits()['borrow_days'] 
            : 7;

        return DB::transaction(function () use ($user, $book, $digitalCopy, $borrowDays) {
            $borrowRequest = $this->borrowRepository->create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'digital_copy_id' => $digitalCopy->id,
                'type' => 'digital',
                'status' => 'active',
                'borrow_date' => Carbon::now(),
                'due_date' => Carbon::now()->addDays($borrowDays),
            ]);

            return $borrowRequest->load(['book', 'digitalCopy']);
        });
    }

    public function reservePhysicalBook(User $user, int $bookId): BorrowRequest
    {
        $book = $this->bookRepository->findById($bookId);
        
        if (!$book || !$book->is_physical_available) {
            throw new \Exception('Book not available for physical borrowing');
        }

        $physicalCopy = $book->availablePhysicalCopies()->first();
        if (!$physicalCopy) {
            throw new \Exception('No physical copies available');
        }

        $activeBorrows = $this->borrowRepository->getActiveBorrows($user);
        $maxBorrows = $user->hasActiveMembership() 
            ? $user->membership->getPlanBenefits()['max_borrows'] 
            : 3;

        if ($activeBorrows->count() >= $maxBorrows) {
            throw new \Exception('Maximum borrow limit reached');
        }

        return DB::transaction(function () use ($user, $book, $physicalCopy) {
            $physicalCopy->update(['status' => 'reserved']);

            $borrowRequest = $this->borrowRepository->create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'physical_copy_id' => $physicalCopy->id,
                'type' => 'physical',
                'status' => 'pending',
            ]);

            return $borrowRequest->load(['book', 'physicalCopy']);
        });
    }

    public function approvePhysicalBorrow(int $borrowId): BorrowRequest
    {
        $borrowRequest = $this->borrowRepository->findById($borrowId);
        
        if (!$borrowRequest || $borrowRequest->type !== 'physical') {
            throw new \Exception('Invalid borrow request');
        }

        $borrowDays = $borrowRequest->user->hasActiveMembership() 
            ? $borrowRequest->user->membership->getPlanBenefits()['borrow_days'] 
            : 7;

        return DB::transaction(function () use ($borrowRequest, $borrowDays) {
            $borrowRequest->physicalCopy->update(['status' => 'borrowed']);
            
            $borrowRequest->update([
                'status' => 'active',
                'borrow_date' => Carbon::now(),
                'due_date' => Carbon::now()->addDays($borrowDays),
            ]);

            return $borrowRequest->load(['user', 'book', 'physicalCopy']);
        });
    }

    public function returnBook(int $borrowId): BorrowRequest
    {
        $borrowRequest = $this->borrowRepository->findById($borrowId);
        
        if (!$borrowRequest || $borrowRequest->status !== 'active') {
            throw new \Exception('Invalid borrow request');
        }

        return DB::transaction(function () use ($borrowRequest) {
            if ($borrowRequest->type === 'physical' && $borrowRequest->physicalCopy) {
                $borrowRequest->physicalCopy->update(['status' => 'available']);
            }

            $borrowRequest->update([
                'status' => 'returned',
                'return_date' => Carbon::now(),
            ]);

            return $borrowRequest->load(['book', 'digitalCopy', 'physicalCopy']);
        });
    }
}


