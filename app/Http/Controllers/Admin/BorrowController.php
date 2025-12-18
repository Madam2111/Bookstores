<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BorrowService;
use App\Repositories\BorrowRequestRepository;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    public function __construct(
        private BorrowRequestRepository $borrowRepository,
        private BorrowService $borrowService
    ) {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!$request->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'type']);
        $borrows = $this->borrowRepository->getAll(array_merge($filters, ['per_page' => 20]));

        return view('admin.borrows.index', compact('borrows'));
    }

    public function approve(int $id)
    {
        try {
            $borrowRequest = $this->borrowService->approvePhysicalBorrow($id);
            return redirect()->route('admin.borrows.index')
                ->with('success', 'Borrow request approved');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function return(int $id)
    {
        try {
            $borrowRequest = $this->borrowService->returnBook($id);
            return redirect()->route('admin.borrows.index')
                ->with('success', 'Book returned successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}


