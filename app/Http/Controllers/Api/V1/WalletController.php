<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function balance(Request $request)
    {
        return response()->json([
            'balance' => (float) $request->user()->wallet_balance,
        ]);
    }

    public function topUp(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'reference' => 'nullable|string',
        ]);

        try {
            $transaction = $this->paymentService->topUpWallet(
                $request->user(),
                $validated['amount'],
                $validated['reference'] ?? null
            );

            return response()->json([
                'data' => $transaction,
                'message' => 'Wallet topped up successfully',
                'new_balance' => (float) $request->user()->fresh()->wallet_balance,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function transactions(Request $request)
    {
        $transactions = $request->user()->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($transactions);
    }
}


