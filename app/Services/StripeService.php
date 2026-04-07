<?php

namespace App\Services;

use App\Models\Order;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\Log;

class StripeService
{
    /**
     * Create a new Stripe service instance.
     */
    public function __construct()
    {
        $this->initializeStripe();
    }

    /**
     * Initialize Stripe with API key.
     */
    protected function initializeStripe(): void
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create a payment intent for an order.
     *
     * @param Order $order
     * @return PaymentIntent
     * @throws ApiErrorException
     */
    public function createPaymentIntent(Order $order): PaymentIntent
    {
        $amount = $this->convertToCents($order->total);
        
        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => strtolower(config('services.stripe.currency', 'usd')),
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'user_id' => $order->user_id,
            ],
            'description' => 'Order #' . $order->order_number . ' - TrendyWear',
        ]);

        // Update order with payment intent ID
        $order->update([
            'stripe_payment_intent_id' => $paymentIntent->id,
        ]);

        return $paymentIntent;
    }

    /**
     * Retrieve a payment intent.
     *
     * @param string $paymentIntentId
     * @return PaymentIntent
     * @throws ApiErrorException
     */
    public function retrievePaymentIntent(string $paymentIntentId): PaymentIntent
    {
        return PaymentIntent::retrieve($paymentIntentId);
    }

    /**
     * Confirm a payment intent.
     *
     * @param string $paymentIntentId
     * @param array $paymentMethod
     * @return PaymentIntent
     * @throws ApiErrorException
     */
    public function confirmPaymentIntent(string $paymentIntentId, array $paymentMethod = []): PaymentIntent
    {
        $params = [];
        if (!empty($paymentMethod)) {
            $params['payment_method'] = $paymentMethod;
            $params['return_url'] = route('payment.return');
        }

        $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
        $paymentIntent->confirm($params);

        return $paymentIntent;
    }

    /**
     * Cancel a payment intent.
     *
     * @param string $paymentIntentId
     * @return PaymentIntent
     * @throws ApiErrorException
     */
    public function cancelPaymentIntent(string $paymentIntentId): PaymentIntent
    {
        $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
        $paymentIntent->cancel();

        return $paymentIntent;
    }

    /**
     * Handle successful payment.
     *
     * @param string $paymentIntentId
     * @return Order|null
     */
    public function handleSuccessfulPayment(string $paymentIntentId): ?Order
    {
        try {
            $paymentIntent = $this->retrievePaymentIntent($paymentIntentId);
            
            if ($paymentIntent->status === 'succeeded') {
                $order = Order::where('stripe_payment_intent_id', $paymentIntentId)->first();
                
                if ($order) {
                    $order->update([
                        'payment_status' => 'paid',
                        'transaction_id' => $paymentIntent->id,
                        'status' => 'processing',
                    ]);
                    
                    return $order;
                }
            }
            
            return null;
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment success handling failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle failed payment.
     *
     * @param string $paymentIntentId
     * @param string|null $reason
     * @return Order|null
     */
    public function handleFailedPayment(string $paymentIntentId, ?string $reason = null): ?Order
    {
        try {
            $order = Order::where('stripe_payment_intent_id', $paymentIntentId)->first();
            
            if ($order) {
                $order->update([
                    'payment_status' => 'failed',
                    'payment_failure_reason' => $reason ?? 'Payment failed',
                ]);
                
                return $order;
            }
            
            return null;
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment failure handling failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle webhook event.
     *
     * @param string $payload
     * @param string $signature
     * @return \Stripe\Event|null
     */
    public function handleWebhook(string $payload, string $signature): ?\Stripe\Event
    {
        try {
            $endpointSecret = config('services.stripe.webhook_secret');
            
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $signature,
                $endpointSecret
            );

            // Handle the event
            switch ($event->type) {
                case 'payment_intent.succeeded':
                    $this->handlePaymentIntentSucceeded($event->data->object);
                    break;
                    
                case 'payment_intent.payment_failed':
                    $this->handlePaymentIntentFailed($event->data->object);
                    break;
                    
                default:
                    Log::info('Unhandled Stripe event type: ' . $event->type);
            }

            return $event;
        } catch (\UnexpectedValueException $e) {
            Log::error('Stripe webhook invalid payload: ' . $e->getMessage());
            return null;
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Stripe webhook invalid signature: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle payment intent succeeded event.
     *
     * @param PaymentIntent $paymentIntent
     */
    protected function handlePaymentIntentSucceeded(PaymentIntent $paymentIntent): void
    {
        $order = Order::where('stripe_payment_intent_id', $paymentIntent->id)->first();
        
        if ($order && $order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'transaction_id' => $paymentIntent->id,
                'status' => 'processing',
            ]);
            
            Log::info('Order payment completed: ' . $order->order_number);
        }
    }

    /**
     * Handle payment intent failed event.
     *
     * @param PaymentIntent $paymentIntent
     */
    protected function handlePaymentIntentFailed(PaymentIntent $paymentIntent): void
    {
        $order = Order::where('stripe_payment_intent_id', $paymentIntent->id)->first();
        
        if ($order) {
            $failureMessage = $paymentIntent->last_payment_error 
                ? $paymentIntent->last_payment_error->message 
                : 'Payment failed';
                
            $order->update([
                'payment_status' => 'failed',
                'payment_failure_reason' => $failureMessage,
            ]);
            
            Log::warning('Order payment failed: ' . $order->order_number . ' - ' . $failureMessage);
        }
    }

    /**
     * Convert amount to cents for Stripe.
     *
     * @param float|int|string|null $amount
     * @return int
     */
    protected function convertToCents(float|int|string|null $amount): int
    {
        return (int) round(((float) ($amount ?? 0)) * 100);
    }

    /**
     * Check if Stripe is in test mode.
     *
     * @return bool
     */
    public function isTestMode(): bool
    {
        $key = config('services.stripe.secret');
        return str_starts_with($key, 'sk_test');
    }

    /**
     * Get Stripe publishable key.
     *
     * @return string
     */
    public function getPublishableKey(): string
    {
        return config('services.stripe.key');
    }
}
