<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookController;
use App\Http\Controllers\Api\V1\BorrowController;
use App\Http\Controllers\Api\V1\WalletController;
use App\Http\Controllers\Api\V1\MembershipController;
use App\Http\Controllers\Api\V1\StoreController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\DownloadController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{id}', [BookController::class, 'show']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);

        // Borrowing
        Route::post('/borrow/digital', [BorrowController::class, 'borrowDigital']);
        Route::post('/borrow/physical', [BorrowController::class, 'reservePhysical']);
        Route::post('/borrow/{id}/return', [BorrowController::class, 'returnBook']);
        Route::get('/borrows/my', [BorrowController::class, 'myBorrows']);

        // Wallet
        Route::get('/wallet/balance', [WalletController::class, 'balance']);
        Route::post('/wallet/topup', [WalletController::class, 'topUp']);
        Route::get('/wallet/transactions', [WalletController::class, 'transactions']);

        // Membership
        Route::get('/membership/plans', [MembershipController::class, 'plans']);
        Route::post('/membership/upgrade', [MembershipController::class, 'upgrade']);
        Route::get('/membership/current', [MembershipController::class, 'current']);

        // Store
        Route::post('/store/checkout', [StoreController::class, 'checkout']);
        Route::get('/store/orders', [StoreController::class, 'orders']);
        Route::get('/store/orders/{id}', [StoreController::class, 'orderDetails']);

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

        // Downloads
        Route::get('/download/{borrowId}/url', [DownloadController::class, 'getDownloadUrl']);
    });

    // Download route (token-based, no auth required)
    Route::get('/download/digital/{token}', [DownloadController::class, 'downloadDigital'])
        ->name('api.v1.download.digital');
});


