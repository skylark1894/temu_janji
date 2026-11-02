<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function createSnapToken(Request $request, MidtransService $midtransService): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'type' => 'nullable|in:dp,final',
        ]);

        $order = Order::with('items')->findOrFail($validated['order_id']);
        $paymentType = $validated['type'] ?? 'dp';

        $result = $midtransService->createSnapToken($order, $paymentType);

        return response()->json([
            'status' => 'success',
            'data' => $result,
        ]);
    }

    public function handleWebhook(Request $request, MidtransService $midtransService): JsonResponse
    {
        $payload = $request->all();
        $result = $midtransService->handleNotification($payload);

        $httpStatus = ($result['status'] === 'success') ? 200 : 400;
        return response()->json($result, $httpStatus);
    }
}

