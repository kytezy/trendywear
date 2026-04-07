<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\StripeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Stripe\Exception\ApiErrorException;

class PaymentController extends Controller
{
    /**
     * The Stripe service instance.
     */
    protected StripeService $stripeService;

    /**
     * The cart service instance.
     */
    protected CartService $cartService;

    /**
     * The order service instance.
     */
    protected OrderService $orderService;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        StripeService $stripeService,
        CartService $cartService,
        OrderService $orderService
    ) {
        $this->stripeService = $stripeService;
        $this->cartService = $cartService;
        $this->orderService = $orderService;
    }

    /**
     * Initialize payment for an order.
     */
    public function initialize(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
        ]);

        $order = Order::where('id', $request->order_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Order is already paid',
            ], 400);
        }

        try {
            // Create payment intent
            $paymentIntent = $this->stripeService->createPaymentIntent($order);

            return response()->json([
                'success' => true,
                'clientSecret' => $paymentIntent->client_secret,
                'publishableKey' => $this->stripeService->getPublishableKey(),
            ]);
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment initialization failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to initialize payment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process payment completion.
     */
    public function complete(Request $request)
    {
        $request->validate([
            'payment_intent_id' => 'required|string',
            'order_id' => 'required|integer',
        ]);

        $order = Order::where('id', $request->order_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        try {
            // Verify payment intent
            $paymentIntent = $this->stripeService->retrievePaymentIntent($request->payment_intent_id);

            if ($paymentIntent->status === 'succeeded') {
                // Update order payment status
                $order->update([
                    'payment_status' => 'paid',
                    'transaction_id' => $paymentIntent->id,
                    'status' => 'processing',
                ]);

                // Clear cart
                $this->cartService->clear();

                return response()->json([
                    'success' => true,
                    'message' => 'Payment successful',
                    'redirect_url' => route('checkout.success', ['order' => $order->order_number]),
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not completed',
                ], 400);
            }
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment completion failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed',
            ], 500);
        }
    }

    /**
     * Handle payment failure.
     */
    public function failed(Request $request)
    {
        $request->validate([
            'payment_intent_id' => 'required|string',
            'order_id' => 'required|integer',
            'error_message' => 'nullable|string',
        ]);

        $order = Order::find($request->order_id);

        if ($order) {
            $order->update([
                'payment_status' => 'failed',
                'payment_failure_reason' => $request->error_message ?? 'Payment failed',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Payment failed',
        ]);
    }

    /**
     * Handle return from payment page.
     */
    public function return(Request $request)
    {
        $paymentIntentId = $request->get('payment_intent');

        if (!$paymentIntentId) {
            return redirect()->route('checkout.index')
                ->with('error', 'Payment cancelled');
        }

        try {
            $paymentIntent = $this->stripeService->retrievePaymentIntent($paymentIntentId);

            if ($paymentIntent->status === 'succeeded') {
                $order = Order::where('stripe_payment_intent_id', $paymentIntentId)->first();
                
                if ($order) {
                    // Clear checkout session
                    Session::forget('checkout_data');
                    
                    return redirect()->route('checkout.success', ['order' => $order->order_number])
                        ->with('success', 'Payment successful!');
                }
            }

            return redirect()->route('checkout.index')
                ->with('error', 'Payment was not completed');
        } catch (ApiErrorException $e) {
            Log::error('Stripe return handling failed: ' . $e->getMessage());
            
            return redirect()->route('checkout.index')
                ->with('error', 'Payment verification failed');
        }
    }

    /**
     * Handle webhook events from Stripe.
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = (string) $request->header('Stripe-Signature', '');

        $event = $this->stripeService->handleWebhook($payload, $signature);

        if ($event) {
            return response()->json(['success' => true], 200);
        }

        return response()->json(['error' => 'Webhook handling failed'], 400);
    }

    /**
     * Display payment page for an order.
     */
    public function page(Request $request, Order $order): View|RedirectResponse
    {
        // Verify user owns this order
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // If already paid, redirect to success
        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', ['order' => $order->order_number]);
        }

        // Create payment intent if not exists
        if (!$order->stripe_payment_intent_id) {
            try {
                $paymentIntent = $this->stripeService->createPaymentIntent($order);
                $clientSecret = $paymentIntent->client_secret;
            } catch (ApiErrorException $e) {
                Log::error('Failed to create payment intent: ' . $e->getMessage());
                
                return view('checkout.payment-error', [
                    'message' => 'Failed to initialize payment. Please try again.',
                ]);
            }
        } else {
            try {
                $paymentIntent = $this->stripeService->retrievePaymentIntent($order->stripe_payment_intent_id);
                $clientSecret = $paymentIntent->client_secret;
            } catch (ApiErrorException $e) {
                Log::error('Failed to retrieve payment intent: ' . $e->getMessage());
                
                // Create new payment intent
                try {
                    $paymentIntent = $this->stripeService->createPaymentIntent($order);
                    $clientSecret = $paymentIntent->client_secret;
                } catch (ApiErrorException $e2) {
                    return view('checkout.payment-error', [
                        'message' => 'Failed to initialize payment. Please try again.',
                    ]);
                }
            }
        }

        return view('checkout.payment', [
            'order' => $order,
            'clientSecret' => $clientSecret,
            'stripeKey' => $this->stripeService->getPublishableKey(),
        ]);
    }

    /**
     * Process checkout with Stripe payment.
     */
    public function processCheckout(Request $request)
    {
        // Get checkout data from session
        $checkoutData = Session::get('checkout_data', []);

        if (empty($checkoutData['shipping'])) {
            return response()->json([
                'success' => false,
                'message' => 'Please complete shipping information',
            ], 400);
        }

        // Validate terms agreement
        if (!$request->has('agree_terms')) {
            return response()->json([
                'success' => false,
                'message' => 'Please agree to terms and conditions',
            ], 400);
        }

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to complete your order',
            ], 401);
        }

        try {
            // Create the order
            $order = $this->orderService->createOrder([
                'user' => $user,
                'shipping' => $checkoutData['shipping'],
                'billing' => $checkoutData['billing'] ?? [],
                'payment_method' => 'stripe',
                'coupon_code' => $checkoutData['coupon_code'] ?? null,
                'notes' => $checkoutData['notes'] ?? null,
            ]);

            // Create Stripe payment intent
            $paymentIntent = $this->stripeService->createPaymentIntent($order);

            // Clear checkout session
            Session::forget('checkout_data');

            return response()->json([
                'success' => true,
                'clientSecret' => $paymentIntent->client_secret,
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);
        } catch (\Exception $e) {
            Log::error('Stripe checkout failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Retry payment for a failed order.
     */
    public function retry(Request $request, Order $order)
    {
        // Verify user owns this order
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status !== 'failed') {
            return redirect()->route('orders.index')
                ->with('error', 'This order cannot be retried');
        }

        try {
            // Cancel old payment intent if exists
            if ($order->stripe_payment_intent_id) {
                try {
                    $this->stripeService->cancelPaymentIntent($order->stripe_payment_intent_id);
                } catch (\Exception $e) {
                    // Ignore cancellation errors
                }
            }

            // Create new payment intent
            $paymentIntent = $this->stripeService->createPaymentIntent($order);

            return response()->json([
                'success' => true,
                'clientSecret' => $paymentIntent->client_secret,
            ]);
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment retry failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to initialize payment: ' . $e->getMessage(),
            ], 500);
        }
    }
}
