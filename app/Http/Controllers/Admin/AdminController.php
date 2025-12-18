<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!$request->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $stats = [
            'total_books' => \App\Models\Book::count(),
            'total_users' => \App\Models\User::where('role', 'user')->count(),
            'active_borrows' => \App\Models\BorrowRequest::where('status', 'active')->count(),
            'pending_orders' => \App\Models\PurchaseOrder::where('status', 'pending')->count(),
            'total_revenue' => \App\Models\Transaction::where('type', 'purchase')
                ->where('status', 'completed')
                ->sum('amount'),
            'overdue_borrows' => \App\Models\BorrowRequest::where('status', 'active')
                ->where('due_date', '<', now())
                ->count(),
        ];

        $recentBorrows = \App\Models\BorrowRequest::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentOrders = \App\Models\PurchaseOrder::with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBorrows', 'recentOrders'));
    }
}


