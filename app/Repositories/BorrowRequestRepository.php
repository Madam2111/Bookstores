<?php

namespace App\Repositories;

use App\Models\BorrowRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BorrowRequestRepository
{
    public function getUserBorrows(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = BorrowRequest::with(['book', 'digitalCopy', 'physicalCopy'])
            ->where('user_id', $user->id);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = BorrowRequest::with(['user', 'book', 'digitalCopy', 'physicalCopy']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function findById(int $id): ?BorrowRequest
    {
        return BorrowRequest::with(['user', 'book', 'digitalCopy', 'physicalCopy', 'fine'])
            ->find($id);
    }

    public function create(array $data): BorrowRequest
    {
        return BorrowRequest::create($data);
    }

    public function update(BorrowRequest $borrowRequest, array $data): BorrowRequest
    {
        $borrowRequest->update($data);
        return $borrowRequest->load(['user', 'book', 'digitalCopy', 'physicalCopy']);
    }

    public function getActiveBorrows(User $user): Collection
    {
        return BorrowRequest::with(['book'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->get();
    }

    public function getOverdueBorrows(): Collection
    {
        return BorrowRequest::with(['user', 'book'])
            ->where('status', 'active')
            ->where('due_date', '<', now())
            ->get();
    }
}


