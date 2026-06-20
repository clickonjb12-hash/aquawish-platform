<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-4xl mx-auto px-4 py-6">
            <a href="<?php echo baseUrl('/designer'); ?>" class="text-blue-600 hover:text-blue-800 mb-4">← Back to Designer</a>
            <h1 class="text-3xl font-bold text-gray-900">Create Your Order</h1>
            <p class="text-gray-600 mt-2">Complete the form below to submit your water bottle order</p>
        </div>
    </div>

    <!-- Form Content -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <form id="orderForm" class="bg-white rounded-lg shadow p-8">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
            <?php if ($draft): ?>
                <input type="hidden" name="draft_id" value="<?php echo $draft['id']; ?>">
            <?php endif; ?>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Left Column: Event Details -->
                <div>
                    <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Event Details</h2>

                    <!-- Event Type -->
                    <div class="form-group mb-6">
                        <label for="eventType" class="block text-sm font-medium text-gray-700 mb-2">Event Type *</label>
                        <select id="eventType" name="event_type" required class="form-control">
                            <option value="">Select event type...</option>
                            <option value="wedding">Wedding</option>
                            <option value="walima">Walima</option>
                            <option value="holud">Holud</option>
                            <option value="birthday">Birthday</option>
                            <option value="corporate">Corporate Event</option>
                            <option value="milad">Milad</option>
                            <option value="islamic_event">Islamic Event</option>
                            <option value="anniversary">Anniversary</option>
                            <option value="custom_event">Custom Event</option>
                        </select>
                        <span class="error-message text-red-600 text-sm mt-1"></span>
                    </div>

                    <!-- Event Date -->
                    <div class="form-group mb-6">
                        <label for="eventDate" class="block text-sm font-medium text-gray-700 mb-2">Event Date *</label>
                        <input type="date" id="eventDate" name="event_date" required class="form-control">
                        <span class="error-message text-red-600 text-sm mt-1"></span>
                    </div>

                    <!-- Delivery Date -->
                    <div class="form-group mb-6">
                        <label for="deliveryDate" class="block text-sm font-medium text-gray-700 mb-2">Delivery Date *</label>
                        <input type="date" id="deliveryDate" name="delivery_date" required class="form-control">
                        <span class="error-message text-red-600 text-sm mt-1"></span>
                    </div>

                    <!-- Location -->
                    <div class="form-group">
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Delivery Location *</label>
                        <input type="text" id="location" name="location" placeholder="e.g., Dhaka, Chittagong" required class="form-control">
                        <span class="error-message text-red-600 text-sm mt-1"></span>
                    </div>
                </div>

                <!-- Right Column: Bottle & Recipient Details -->
                <div>
                    <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Bottle Details</h2>

                    <!-- Bottle Size -->
                    <div class="form-group mb-6">
                        <label for="bottleSize" class="block text-sm font-medium text-gray-700 mb-2">Bottle Size *</label>
                        <select id="bottleSize" name="bottle_size" required onchange="updatePrice()" class="form-control">
                            <option value="">Select size...</option>
                            <?php foreach ($bottleSizes as $size): ?>
                                <option value="<?php echo htmlspecialchars($size['parameter']); ?>" data-price="<?php echo $size['price']; ?>">
                                    <?php echo htmlspecialchars($size['parameter']); ?> - Tk. <?php echo number_format($size['price'], 0); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-message text-red-600 text-sm mt-1"></span>
                    </div>

                    <!-- Quantity -->
                    <div class="form-group mb-6">
                        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="100" required onchange="updatePrice()" class="form-control">
                        <span class="error-message text-red-600 text-sm mt-1"></span>
                    </div>

                    <!-- Price Calculation -->
                    <div class="form-group bg-blue-50 p-4 rounded-lg">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600">Unit Price:</span>
                            <span id="unitPrice" class="font-semibold">Tk. 0</span>
                        </div>
                        <div class="flex justify-between items-center text-lg font-bold">
                            <span>Total Price:</span>
                            <span id="totalPrice" class="text-blue-600">Tk. 0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recipient Details Section -->
            <div class="mt-12 pt-8 border-t">
                <h2 class="text-lg font-semibold mb-6">Recipient Information (Optional)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="brideName" class="block text-sm font-medium text-gray-700 mb-2">Bride/Person 1 Name</label>
                        <input type="text" id="brideName" name="bride_name" placeholder="e.g., Sarah" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="groomName" class="block text-sm font-medium text-gray-700 mb-2">Groom/Person 2 Name</label>
                        <input type="text" id="groomName" name="groom_name" placeholder="e.g., Ahmed" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="familyName" class="block text-sm font-medium text-gray-700 mb-2">Family Name</label>
                        <input type="text" id="familyName" name="family_name" placeholder="e.g., Khan" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="hostName" class="block text-sm font-medium text-gray-700 mb-2">Host Name</label>
                        <input type="text" id="hostName" name="host_name" placeholder="e.g., Family Name" class="form-control">
                    </div>
                    <div class="md:col-span-2 form-group">
                        <label for="greetingMessage" class="block text-sm font-medium text-gray-700 mb-2">Greeting Message</label>
                        <textarea id="greetingMessage" name="greeting_message" rows="3" placeholder="e.g., Congratulations on your special day!" class="form-control"></textarea>
                    </div>
                    <div class="md:col-span-2 form-group">
                        <label for="specialInstructions" class="block text-sm font-medium text-gray-700 mb-2">Special Instructions</label>
                        <textarea id="specialInstructions" name="special_instructions" rows="3" placeholder="Any special requests or instructions..." class="form-control"></textarea>
                    </div>
                </div>
            </div>

            <!-- Color Preferences -->
            <div class="mt-8 form-group">
                <label for="colorPreferences" class="block text-sm font-medium text-gray-700 mb-2">Color Preferences</label>
                <input type="text" id="colorPreferences" name="color_preferences" placeholder="e.g., Blue and Gold" class="form-control">
            </div>

            <!-- Terms & Conditions -->
            <div class="mt-8 form-group">
                <label class="flex items-center">
                    <input type="checkbox" name="agree_terms" required class="mr-2" style="width: 18px; height: 18px;">
                    <span class="text-sm text-gray-700">I agree to the terms and conditions and understand the order process</span>
                </label>
                <span class="error-message text-red-600 text-sm mt-1"></span>
            </div>

            <!-- Form Actions -->
            <div class="mt-12 flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    ✓ Submit Order
                </button>
                <a href="<?php echo baseUrl('/designer'); ?>" class="flex-1 text-center bg-gray-200 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Edit Design
                </a>
            </div>

            <!-- Info Box -->
            <div class="mt-8 bg-blue-50 border-l-4 border-blue-600 p-4 rounded">
                <h3 class="font-semibold text-blue-900 mb-2">Next Steps After Order Submission:</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li>✓ Our team will review your order within 24 hours</li>
                    <li>✓ You'll receive a confirmation email with payment details</li>
                    <li>✓ After payment, production will begin</li>
                    <li>✓ Your design will be prepared and sent for approval</li>
                    <li>✓ You can track progress in your account</li>
                </ul>
            </div>
        </form>
    </div>
</div>

<style>
.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 1rem;
    font-family: inherit;
    transition: border-color 0.2s ease;
}

.form-control:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #374151;
    font-weight: 500;
    font-size: 0.875rem;
}

.error-message {
    display: none;
}

.form-control.is-invalid {
    border-color: #ef4444;
}

.form-control.is-invalid ~ .error-message {
    display: block;
}
</style>

<script>
document.getElementById('orderForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    // Clear previous errors
    document.querySelectorAll('.form-control').forEach(el => {
        el.classList.remove('is-invalid');
        el.parentElement.querySelector('.error-message').innerHTML = '';
    });

    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    AquaWish.ajax.post('/orders/create', JSON.stringify(data), function(err, response) {
        if (err || !response.success) {
            if (response.errors) {
                Object.keys(response.errors).forEach(field => {
                    const input = document.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('is-invalid');
                        input.parentElement.querySelector('.error-message').innerHTML = response.errors[field][0];
                    }
                });
            }
            AquaWish.message.error(response.message || 'Failed to create order');
        } else {
            AquaWish.message.success('Order created successfully!');
            setTimeout(() => {
                window.location.href = response.redirect;
            }, 1500);
        }
    });
});

function updatePrice() {
    const sizeSelect = document.getElementById('bottleSize');
    const quantityInput = document.getElementById('quantity');
    const selectedOption = sizeSelect.options[sizeSelect.selectedIndex];

    if (selectedOption.value) {
        const unitPrice = parseInt(selectedOption.dataset.price) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        const totalPrice = unitPrice * quantity;

        document.getElementById('unitPrice').textContent = 'Tk. ' + unitPrice.toLocaleString();
        document.getElementById('totalPrice').textContent = 'Tk. ' + totalPrice.toLocaleString();
    }
}

// Set minimum delivery date to event date + 7 days
document.getElementById('eventDate').addEventListener('change', function() {
    const eventDate = new Date(this.value);
    const minDeliveryDate = new Date(eventDate.getTime() + 7 * 24 * 60 * 60 * 1000);
    document.getElementById('deliveryDate').min = minDeliveryDate.toISOString().split('T')[0];
});
</script>
