@extends('layouts.app')

@section('title', 'Payment - TrendyWear')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold mb-4">Order Summary</h2>
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-600">Order #{{ $order->order_number }}</p>
                    <p class="text-2xl font-bold text-primary">${{ number_format($order->total, 2) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">{{ $order->items->count() }} items</p>
                    <p class="text-sm text-gray-500">{{ $order->payment_status === 'paid' ? 'Paid' : 'Pending' }}</p>
                </div>
            </div>
        </div>

        <!-- Stripe Payment Form -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold mb-4">Payment Details</h2>
            
            <form id="payment-form" method="POST" action="{{ route('payment.initialize') }}">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                
                <div id="payment-element" class="mb-6">
                    <!-- Stripe Elements will be mounted here -->
                </div>
                
                <div id="error-message" class="hidden mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
                    <p class="text-red-600 text-sm" id="error-text"></p>
                </div>
                
                <button 
                    type="submit" 
                    id="submit-button"
                    class="w-full bg-primary text-white py-3 px-6 rounded-lg font-semibold hover:bg-gray-800 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span id="button-text">Pay ${{ number_format($order->total, 2) }}</span>
                    <span id="spinner" class="hidden">
                        <svg class="animate-spin h-5 w-5 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </span>
                </button>
            </form>
            
            <div class="mt-4 flex items-center justify-center gap-2 text-gray-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <span class="text-sm">Secured by Stripe</span>
            </div>
        </div>

        <!-- Cancel Link -->
        <div class="mt-6 text-center">
            <a href="{{ route('orders.show', $order->id) }}" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-arrow-left mr-2"></i> Cancel and go back to order
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('{{ $stripeKey }}');
    const clientSecret = '{{ $clientSecret }}';

    // Initialize Stripe Elements
    const elements = stripe.elements({
        clientSecret: clientSecret,
        appearance: {
            theme: 'stripe',
            variables: {
                colorPrimary: '#1a1a1a',
                colorBackground: '#ffffff',
                colorText: '#1a1a1a',
                colorDanger: '#ef4444',
                fontFamily: 'Inter, sans-serif',
                spacingUnit: '4px',
                borderRadius: '8px',
            },
        },
    });

    const paymentElement = elements.create('payment');
    paymentElement.mount('#payment-element');

    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');
    const buttonText = document.getElementById('button-text');
    const spinner = document.getElementById('spinner');
    const errorMessage = document.getElementById('error-message');
    const errorText = document.getElementById('error-text');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // Disable the button
        submitButton.disabled = true;
        buttonText.classList.add('hidden');
        spinner.classList.remove('hidden');
        errorMessage.classList.add('hidden');

        const { error } = await stripe.confirmPayment({
            elements: elements,
            redirect: 'if_required',
        });

        if (error) {
            // Show error
            errorText.textContent = error.message;
            errorMessage.classList.remove('hidden');
            
            // Re-enable the button
            submitButton.disabled = false;
            buttonText.classList.remove('hidden');
            spinner.classList.add('hidden');
        } else {
            // Payment succeeded - redirect to success
            window.location.href = '{{ route("checkout.success", $order->order_number) }}';
        }
    });
</script>
@endpush
@endsection
