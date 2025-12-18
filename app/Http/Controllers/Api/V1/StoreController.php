<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\OrderItem;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'required|exists:books,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|string',
            'payment_method' => 'nullable|in:wallet,cash',
        ]);

        $user = $request->user();

        try {
            return DB::transaction(function () use ($user, $validated) {
                $totalAmount = 0;
                $items = [];

                foreach ($validated['items'] as $item) {
                    $book = \App\Models\Book::find($item['book_id']);
                    if (!$book || !$book->is_physical_available) {
                        throw new \Exception("Book {$book->title} is not available");
                    }

                    $subtotal = $book->price * $item['quantity'];
                    $totalAmount += $subtotal;

                    $items[] = [
                        'book' => $book,
                        'quantity' => $item['quantity'],
                        'price' => $book->price,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = PurchaseOrder::create([
                    'user_id' => $user->id,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'shipping_address' => $validated['shipping_address'],
                    'payment_method' => $validated['payment_method'] ?? 'wallet',
                ]);

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $item['book']->id,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                if ($validated['payment_method'] === 'wallet') {
                    $this->paymentService->processPurchase($user, $order);
                }

                return response()->json([
                    'data' => $order->load('items.book'),
                    'message' => 'Order placed successfully',
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function orders(Request $request)
    {
        $orders = $request->user()->purchaseOrders()
            ->with('items.book')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($orders);
    }

    public function orderDetails(Request $request, int $id)
    {
        $order = PurchaseOrder::with('items.book')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($order);
    }
}


