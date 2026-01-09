<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Webhook;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function stripe(Request $request)
    {
        $validator = $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($request->order_id);

        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($order->payment_status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Order already processed'
            ], 400);
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => (int)($order->grand_total * 100), // Convert to cents
                'currency' => 'rub',
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
            ]);

            $order->update([
                'payment_method' => 'stripe',
                'payment_id' => $paymentIntent->id,
            ]);

            return response()->json([
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe payment error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed'
            ], 500);
        }
    }

    public function yukassa(Request $request)
    {
        $validator = $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($request->order_id);

        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($order->payment_status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Order already processed'
            ], 400);
        }

        // ЮKassa API integration would go here
        // This is a simplified example
        $paymentId = 'yukassa_' . uniqid();

        $order->update([
            'payment_method' => 'yukassa',
            'payment_id' => $paymentId,
        ]);

        return response()->json([
            'success' => true,
            'payment_id' => $paymentId,
            'redirect_url' => 'https://yoomoney.ru/checkout/payments/v2/payment?orderId=' . $paymentId,
        ]);
    }

    public function stripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\Exception $e) {
            Log::error('Stripe webhook signature verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $paymentIntent = $event->data->object;
            $orderId = $paymentIntent->metadata->order_id;

            $order = Order::find($orderId);
            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                ]);

                Log::info("Order {$order->order_number} payment confirmed via Stripe");
            }
        }

        return response()->json(['status' => 'success']);
    }

    public function yukassaWebhook(Request $request)
    {
        // ЮKassa webhook handling would go here
        // This is a simplified example
        
        $data = $request->all();
        
        if (isset($data['event']) && $data['event'] === 'payment.succeeded') {
            $paymentId = $data['object']['id'];
            
            $order = Order::where('payment_id', $paymentId)->first();
            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                ]);

                Log::info("Order {$order->order_number} payment confirmed via ЮKassa");
            }
        }

        return response()->json(['status' => 'success']);
    }
}

