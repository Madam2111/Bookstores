<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BorrowRequestResource;
use App\Services\BorrowService;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    public function __construct(
        private BorrowService $borrowService
    ) {}

    public function borrowDigital(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'format' => 'nullable|in:pdf,epub,audiobook',
        ]);

        try {
            $borrowRequest = $this->borrowService->borrowDigitalBook(
                $request->user(),
                $validated['book_id'],
                $validated['format'] ?? 'pdf'
            );

            return response()->json([
                'data' => new BorrowRequestResource($borrowRequest),
                'message' => 'Book borrowed successfully',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function reservePhysical(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        try {
            $borrowRequest = $this->borrowService->reservePhysicalBook(
                $request->user(),
                $validated['book_id']
            );

            return response()->json([
                'data' => new BorrowRequestResource($borrowRequest),
                'message' => 'Physical book reserved successfully',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function returnBook(Request $request, int $id)
    {
        try {
            $borrowRequest = $this->borrowService->returnBook($id);

            return response()->json([
                'data' => new BorrowRequestResource($borrowRequest),
                'message' => 'Book returned successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function myBorrows(Request $request)
    {
        $filters = $request->only(['status', 'type', 'per_page']);
        $borrows = app(\App\Repositories\BorrowRequestRepository::class)
            ->getUserBorrows($request->user(), $filters);

        return BorrowRequestResource::collection($borrows);
    }
}


