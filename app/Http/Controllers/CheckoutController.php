<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * The cart service instance.
     */
    protected CartService $cartService;

    /**
     * The order service instance.
     */
    protected OrderService $orderService;

    /**
     * Checkout steps.
     */
    const STEP_SHIPPING = 'shipping';
    const STEP_PAYMENT = 'payment';
    const STEP_SUMMARY = 'summary';
    const STEP_SUCCESS = 'success';

    /**
     * Create a new controller instance.
     */
    public function __construct(CartService $cartService, OrderService $orderService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
    }

    /**
     * Display the checkout page.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // Check if cart is empty
        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }

        // Get current step from session or URL
        $step = $request->get('step', self::STEP_SHIPPING);
        
        // Validate step
        if (!in_array($step, [self::STEP_SHIPPING, self::STEP_PAYMENT, self::STEP_SUMMARY])) {
            $step = self::STEP_SHIPPING;
        }

        // Get checkout data from session
        $checkoutData = Session::get('checkout_data', [
            'shipping' => [],
            'billing' => [],
            'payment_method' => 'cod',
            'coupon_code' => '',
            'notes' => '',
        ]);

        // Get user addresses
        $user = $request->user();
        $addresses = $user ? Address::where('user_id', $user->id)->get() : collect();

        // Get cart items
        $cartItems = $this->cartService->items();
        $cartTotal = $this->cartService->total();
        
        // Calculate order summary
        $summary = $this->calculateSummary($cartItems, $cartTotal, $checkoutData);

        return view('checkout.index', compact(
            'step',
            'checkoutData',
            'addresses',
            'cartItems',
            'cartTotal',
            'summary'
        ));
    }

    /**
     * Process shipping information step.
     */
    public function shipping(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'address_line2' => 'nullable|string|max:500',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'save_address' => 'nullable|boolean',
        ]);

        $countryAliases = [
            'US' => 'United States',
            'USA' => 'United States',
            'CA' => 'Canada',
            'UK' => 'United Kingdom',
            'GB' => 'United Kingdom',
            'AU' => 'Australia',
        ];
        $country = trim((string) ($validated['country'] ?? ''));
        $validated['country'] = $countryAliases[strtoupper($country)] ?? $country;

        // Get existing checkout data
        $checkoutData = Session::get('checkout_data', []);
        
        // Update shipping data
        $checkoutData['shipping'] = $validated;
        
        // Save to session
        Session::put('checkout_data', $checkoutData);

        // Redirect to payment step
        return redirect()->route('checkout.index', ['step' => self::STEP_PAYMENT]);
    }

    /**
     * Process payment method step.
     */
    public function payment(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cod,card,upi,netbanking,wallet',
        ]);

        // Get existing checkout data
        $checkoutData = Session::get('checkout_data', []);
        
        // Update payment method
        $checkoutData['payment_method'] = $validated['payment_method'];
        
        // Save to session
        Session::put('checkout_data', $checkoutData);

        // Redirect to summary step
        return redirect()->route('checkout.index', ['step' => self::STEP_SUMMARY]);
    }

    /**
     * Process order summary and place order.
     */
    public function summary(Request $request)
    {
        // Get checkout data
        $checkoutData = Session::get('checkout_data', []);

        // Validate checkout data
        if (empty($checkoutData['shipping'])) {
            return redirect()->route('checkout.index', ['step' => self::STEP_SHIPPING])
                ->with('error', 'Please complete shipping information');
        }

        // Additional validation
        $request->validate([
            'agree_terms' => 'required|accepted',
        ]);

        // Get user
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to complete your order');
        }

        try {
            // Create the order
            $order = $this->orderService->createOrder([
                'user' => $user,
                'shipping' => $checkoutData['shipping'],
                'billing' => $checkoutData['billing'] ?? [],
                'payment_method' => $checkoutData['payment_method'],
                'coupon_code' => $checkoutData['coupon_code'] ?? null,
                'notes' => $checkoutData['notes'] ?? null,
            ]);

            // Clear checkout session
            Session::forget('checkout_data');

            // Redirect to success page
            return redirect()->route('checkout.success', ['order' => $order->order_number]);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display order success page.
     */
    public function success(Request $request, string $orderNumber): View
    {
        $order = $this->orderService->getOrderByNumber($orderNumber);

        if (!$order) {
            abort(404);
        }

        // Verify user owns this order
        $user = $request->user();
        if (!$user || $order->user_id !== $user->id) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }

    /**
     * Apply coupon code.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string|max:50',
        ]);

        // Get checkout data
        $checkoutData = Session::get('checkout_data', []);
        $checkoutData['coupon_code'] = strtoupper($request->coupon_code);
        Session::put('checkout_data', $checkoutData);

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully',
        ]);
    }

    /**
     * Remove coupon code.
     */
    public function removeCoupon(Request $request)
    {
        // Get checkout data
        $checkoutData = Session::get('checkout_data', []);
        $checkoutData['coupon_code'] = null;
        Session::put('checkout_data', $checkoutData);

        return response()->json([
            'success' => true,
            'message' => 'Coupon removed successfully',
        ]);
    }

    /**
     * Go back to previous step.
     */
    public function back(Request $request)
    {
        $currentStep = $request->get('current_step');
        
        $steps = [
            self::STEP_PAYMENT => self::STEP_SHIPPING,
            self::STEP_SUMMARY => self::STEP_PAYMENT,
        ];

        $previousStep = $steps[$currentStep] ?? self::STEP_SHIPPING;

        return redirect()->route('checkout.index', ['step' => $previousStep]);
    }

    /**
     * Calculate order summary.
     */
    protected function calculateSummary(array $cartItems, float $cartTotal, array $checkoutData): array
    {
        $subtotal = $cartTotal;
        
        // Calculate shipping
        $shipping = $subtotal >= 100 ? 0 : 9.99;
        
        // Calculate tax
        $tax = round($subtotal * (8 / 100), 2);
        
        // Calculate discount
        $discount = 0;
        $couponCode = $checkoutData['coupon_code'] ?? null;
        
        if ($couponCode) {
            $coupons = [
                'WELCOME10' => ['type' => 'percent', 'value' => 10],
                'SAVE20' => ['type' => 'percent', 'value' => 20],
                'FLAT50' => ['type' => 'fixed', 'value' => 50],
            ];
            
            if (isset($coupons[$couponCode])) {
                $coupon = $coupons[$couponCode];
                if ($coupon['type'] === 'percent') {
                    $discount = round($subtotal * ($coupon['value'] / 100), 2);
                } else {
                    $discount = min($coupon['value'], $subtotal);
                }
            }
        }
        
        $total = max($subtotal + $shipping + $tax - $discount, 0);

        return [
            'subtotal' => round($subtotal, 2),
            'shipping' => round($shipping, 2),
            'tax' => round($tax, 2),
            'discount' => round($discount, 2),
            'total' => round($total, 2),
            'item_count' => count($cartItems),
            'free_shipping' => $subtotal >= 100,
        ];
    }

    /**
     * Save address for future use.
     */
    protected function saveAddress(array $addressData, int $userId, string $type): Address
    {
        // Check if address exists
        $address = Address::where('user_id', $userId)
            ->where('address_type', $type)
            ->where('address_line1', $addressData['address'])
            ->where('city', $addressData['city'])
            ->first();

        if (!$address) {
            $address = Address::create([
                'user_id' => $userId,
                'name' => $addressData['first_name'] . ' ' . $addressData['last_name'],
                'phone' => $addressData['phone'],
                'address_line1' => $addressData['address'],
                'address_line2' => $addressData['address_line2'] ?? null,
                'city' => $addressData['city'],
                'state' => $addressData['state'],
                'postal_code' => $addressData['postal_code'],
                'country' => $addressData['country'],
                'address_type' => $type,
                'is_default' => Address::where('user_id', $userId)->count() === 0,
            ]);
        }

        return $address;
    }
}
