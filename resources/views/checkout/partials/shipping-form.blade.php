<!-- Shipping Information Form -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Shipping Information</h2>
    
    @auth
    <!-- Saved Addresses -->
    @if($addresses->isNotEmpty())
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Saved Addresses</label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($addresses->where('address_type', 'shipping') as $address)
            <label class="border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-accent transition-colors">
                <input type="radio" name="saved_address" value="{{ $address->id }}" class="mr-2 saved-address-radio" 
                    data-first-name="{{ explode(' ', $address->name)[0] ?? '' }}"
                    data-last-name="{{ explode(' ', $address->name)[1] ?? '' }}"
                    data-phone="{{ $address->phone }}"
                    data-address="{{ $address->address_line1 }}"
                    data-address2="{{ $address->address_line2 }}"
                    data-city="{{ $address->city }}"
                    data-state="{{ $address->state }}"
                    data-zip="{{ $address->postal_code }}"
                    data-country="{{ $address->country }}">
                <div class="text-sm">
                    <p class="font-medium">{{ $address->name }}</p>
                    <p class="text-gray-500">{{ $address->address_line1 }}</p>
                    <p class="text-gray-500">{{ $address->city }}, {{ $address->state }} {{ $address->postal_code }}</p>
                </div>
            </label>
            @endforeach
        </div>
    </div>
    @endif
    @endauth

    @php
        $countries = config('countries', []);
        $selectedCountryRaw = old('country', $checkoutData['shipping']['country'] ?? 'United States');
        $countryAliases = [
            'US' => 'United States',
            'USA' => 'United States',
            'CA' => 'Canada',
            'UK' => 'United Kingdom',
            'GB' => 'United Kingdom',
            'AU' => 'Australia',
        ];
        $selectedCountry = trim((string) ($countryAliases[strtoupper((string) $selectedCountryRaw)] ?? $selectedCountryRaw));
        if ($selectedCountry === '') {
            $selectedCountry = 'United States';
        }
    @endphp

    <form action="{{ route('checkout.shipping') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                <input type="text" name="first_name" required 
                    value="{{ old('first_name', $checkoutData['shipping']['first_name'] ?? auth()->user()?->name) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                @error('first_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                <input type="text" name="last_name" required 
                    value="{{ old('last_name', $checkoutData['shipping']['last_name'] ?? '') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                @error('last_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                <input type="email" name="email" required 
                    value="{{ old('email', $checkoutData['shipping']['email'] ?? auth()->user()?->email) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                <input type="tel" name="phone" required 
                    value="{{ old('phone', $checkoutData['shipping']['phone'] ?? '') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Street Address *</label>
                <input type="text" name="address" required 
                    value="{{ old('address', $checkoutData['shipping']['address'] ?? '') }}"
                    placeholder="Street address"
                    autocomplete="street-address"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2">
                <input type="text" name="address_line2" 
                    value="{{ old('address_line2', $checkoutData['shipping']['address_line2'] ?? '') }}"
                    placeholder="Apartment, suite, unit, etc. (optional)"
                    autocomplete="address-line2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                <input type="text" name="city" required 
                    value="{{ old('city', $checkoutData['shipping']['city'] ?? '') }}"
                    autocomplete="address-level2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                @error('city')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">State/Province *</label>
                <input type="text" name="state" required 
                    value="{{ old('state', $checkoutData['shipping']['state'] ?? '') }}"
                    autocomplete="address-level1"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                @error('state')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ZIP/Postal Code *</label>
                <input type="text" name="postal_code" required 
                    value="{{ old('postal_code', $checkoutData['shipping']['postal_code'] ?? '') }}"
                    autocomplete="postal-code"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                @error('postal_code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Country *</label>
                <select name="country" required autocomplete="country-name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                    @if($selectedCountry !== '' && !in_array($selectedCountry, $countries, true))
                        <option value="{{ $selectedCountry }}" selected>{{ $selectedCountry }}</option>
                    @endif
                    @foreach($countries as $country)
                        <option value="{{ $country }}" {{ $selectedCountry === $country ? 'selected' : '' }}>{{ $country }}</option>
                    @endforeach
                </select>
                @error('country')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Save Address Option -->
        @auth
        <div class="mt-6">
            <label class="flex items-center">
                <input type="checkbox" name="save_address" value="1" class="rounded text-accent focus:ring-accent">
                <span class="ml-2 text-gray-600">Save this address for next time</span>
            </label>
        </div>
        @endauth

        <div class="mt-8 flex justify-end">
            <button type="submit" class="px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                Continue to Payment
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const savedAddressRadios = document.querySelectorAll('.saved-address-radio');
    const countrySelect = document.querySelector('select[name="country"]');
    const countryAliases = {
        US: 'United States',
        USA: 'United States',
        CA: 'Canada',
        UK: 'United Kingdom',
        GB: 'United Kingdom',
        AU: 'Australia'
    };

    const normalizeCountry = (country) => {
        if (!countrySelect || !country) {
            return '';
        }

        const countryValue = country.trim();
        const countryByCode = countryAliases[countryValue.toUpperCase()] || countryValue;
        const options = Array.from(countrySelect.options);
        const byValue = options.find(option => option.value.toLowerCase() === countryByCode.toLowerCase());

        if (byValue) {
            return byValue.value;
        }

        const byLabel = options.find(option => option.textContent.trim().toLowerCase() === countryValue.toLowerCase());
        return byLabel ? byLabel.value : '';
    };
    
    savedAddressRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                document.querySelector('input[name="first_name"]').value = this.dataset.firstName || '';
                document.querySelector('input[name="last_name"]').value = this.dataset.lastName || '';
                document.querySelector('input[name="phone"]').value = this.dataset.phone || '';
                document.querySelector('input[name="address"]').value = this.dataset.address || '';
                document.querySelector('input[name="address_line2"]').value = this.dataset.address2 || '';
                document.querySelector('input[name="city"]').value = this.dataset.city || '';
                document.querySelector('input[name="state"]').value = this.dataset.state || '';
                document.querySelector('input[name="postal_code"]').value = this.dataset.zip || '';
                if (countrySelect) {
                    countrySelect.value = normalizeCountry(this.dataset.country) || 'United States';
                }
            }
        });
    });
});
</script>
