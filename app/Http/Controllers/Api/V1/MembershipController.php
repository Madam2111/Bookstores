<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MembershipController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function plans()
    {
        return response()->json([
            'plans' => [
                'basic' => [
                    'name' => 'Basic',
                    'price' => 0,
                    'max_borrows' => 3,
                    'borrow_days' => 7,
                ],
                'premium' => [
                    'name' => 'Premium',
                    'price' => 500,
                    'max_borrows' => 5,
                    'borrow_days' => 14,
                ],
                'vip' => [
                    'name' => 'VIP',
                    'price' => 1000,
                    'max_borrows' => 10,
                    'borrow_days' => 30,
                ],
            ],
        ]);
    }

    public function upgrade(Request $request)
    {
        $validated = $request->validate([
            'plan' => 'required|in:basic,premium,vip',
        ]);

        $user = $request->user();
        $plan = $validated['plan'];

        $prices = [
            'basic' => 0,
            'premium' => 500,
            'vip' => 1000,
        ];

        $price = $prices[$plan];

        if ($plan !== 'basic' && $user->wallet_balance < $price) {
            return response()->json([
                'message' => 'Insufficient wallet balance',
            ], 400);
        }

        try {
            return DB::transaction(function () use ($user, $plan, $price) {
                // Deactivate current membership
                if ($user->membership) {
                    $user->membership->update(['is_active' => false]);
                }

                // Create new membership
                $membership = Membership::create([
                    'user_id' => $user->id,
                    'plan' => $plan,
                    'start_date' => Carbon::now(),
                    'end_date' => Carbon::now()->addYear(),
                    'is_active' => true,
                ]);

                // Process payment if not basic
                if ($plan !== 'basic') {
                    $this->paymentService->processFine($user, $price, 0, "Membership upgrade to {$plan}");
                }

                return response()->json([
                    'data' => $membership,
                    'message' => 'Membership upgraded successfully',
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function current(Request $request)
    {
        $membership = $request->user()->membership;

        return response()->json([
            'membership' => $membership,
            'benefits' => $membership ? $membership->getPlanBenefits() : null,
        ]);
    }
}


