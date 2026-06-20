<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-4xl mx-auto px-4 py-6">
            <a href="<?php echo baseUrl('/orders'); ?>" class="text-blue-600 hover:text-blue-800 mb-4">← Back to Orders</a>
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Order <?php echo htmlspecialchars($order['order_number']); ?></h1>
                    <p class="text-gray-600 mt-2">Placed on <?php echo formatDate($order['created_at'], 'F d, Y'); ?></p>
                </div>
                <span class="px-4 py-2 text-sm font-semibold rounded-full <?php
                    echo match($order['status']) {
                        'completed' => 'bg-green-100 text-green-800',
                        'cancelled' => 'bg-red-100 text-red-800',
                        'designing', 'printing' => 'bg-blue-100 text-blue-800',
                        'approved' => 'bg-purple-100 text-purple-800',
                        'new' => 'bg-gray-100 text-gray-800',
                        default => 'bg-yellow-100 text-yellow-800'
                    };
                ?>">
                    <?php echo htmlspecialchars(statusLabel($order['status'])); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-semibold text-gray-600 uppercase mb-4">Order Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Event Type:</span>
                        <span class="font-semibold capitalize"><?php echo htmlspecialchars(str_replace('_', ' ', $order['event_type'])); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Event Date:</span>
                        <span class="font-semibold"><?php echo formatDate($order['event_date'], 'M d, Y'); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Delivery Date:</span>
                        <span class="font-semibold"><?php echo formatDate($order['delivery_date'], 'M d, Y'); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Location:</span>
                        <span class="font-semibold"><?php echo htmlspecialchars($order['location']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-semibold text-gray-600 uppercase mb-4">Pricing</h3>
                <div class="space-y-3">
                    <?php foreach ($items as $item): ?>
                        <div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600"><?php echo htmlspecialchars($item['bottle_size']); ?></span>
                                <span>x <?php echo $item['quantity']; ?></span>
                            </div>
                            <div class="flex justify-between font-semibold">
                                <span>Tk. <?php echo number_format($item['unit_price'], 0); ?></span>
                                <span>Tk. <?php echo number_format($item['subtotal'], 0); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="border-t pt-3">
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total:</span>
                            <span class="text-blue-600">Tk. <?php echo number_format($order['total_price'], 0); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-semibold text-gray-600 uppercase mb-4">Payment Status</h3>
                <div class="space-y-4">
                    <div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full <?php
                            echo $order['payment_status'] === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
                        ?>">
                            <?php echo ucfirst(htmlspecialchars($order['payment_status'])); ?>
                        </span>
                    </div>
                    <?php if ($order['payment_status'] === 'pending'): ?>
                        <button class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Proceed to Payment
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recipient Information -->
        <?php if ($details): ?>
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Recipient Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php if (!empty($details['bride_name'])): ?>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Bride/Person 1</label>
                            <p class="text-gray-900 font-semibold"><?php echo htmlspecialchars($details['bride_name']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($details['groom_name'])): ?>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Groom/Person 2</label>
                            <p class="text-gray-900 font-semibold"><?php echo htmlspecialchars($details['groom_name']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($details['family_name'])): ?>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Family Name</label>
                            <p class="text-gray-900 font-semibold"><?php echo htmlspecialchars($details['family_name']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($details['host_name'])): ?>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Host Name</label>
                            <p class="text-gray-900 font-semibold"><?php echo htmlspecialchars($details['host_name']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($details['greeting_message'])): ?>
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium text-gray-600">Greeting Message</label>
                            <p class="text-gray-900 italic"><?php echo htmlspecialchars($details['greeting_message']); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($details['special_instructions'])): ?>
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium text-gray-600">Special Instructions</label>
                            <p class="text-gray-900"><?php echo htmlspecialchars($details['special_instructions']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Status Timeline -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Status History</h2>
            <?php if (!empty($statusLogs)): ?>
                <div class="space-y-4">
                    <?php foreach ($statusLogs as $log): ?>
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                                <div class="h-8 w-0.5 bg-blue-200"></div>
                            </div>
                            <div class="pb-4">
                                <p class="font-semibold text-gray-900">
                                    <?php echo statusLabel($log['new_status']); ?>
                                </p>
                                <p class="text-sm text-gray-600">
                                    <?php echo formatDate($log['created_at'], 'M d, Y \a\t g:i A'); ?>
                                </p>
                                <?php if (!empty($log['note'])): ?>
                                    <p class="text-sm text-gray-700 mt-1"><?php echo htmlspecialchars($log['note']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-600">No status updates yet</p>
            <?php endif; ?>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Actions</h2>
            <div class="flex flex-wrap gap-4">
                <?php if ($order['status'] !== 'cancelled' && in_array($order['status'], ['new', 'pending_review', 'under_review', 'awaiting_approval'])): ?>
                    <button onclick="cancelOrder(<?php echo $order['id']; ?>)" class="bg-red-100 text-red-600 px-4 py-2 rounded-lg font-semibold hover:bg-red-200 transition">
                        ✕ Cancel Order
                    </button>
                <?php endif; ?>
                <a href="<?php echo baseUrl('/orders'); ?>" class="bg-gray-200 text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Back to Orders
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function cancelOrder(orderId) {
    if (confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
        AquaWish.ajax.post('/orders/' + orderId + '/cancel', {}, function(err, response) {
            if (!err && response.success) {
                AquaWish.message.success('Order cancelled successfully');
                setTimeout(() => location.reload(), 1500);
            } else {
                AquaWish.message.error(response.message || 'Failed to cancel order');
            }
        });
    }
}
</script>
