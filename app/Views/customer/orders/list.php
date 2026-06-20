<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Orders</h1>
                <p class="text-gray-600 mt-2">Track and manage all your water bottle orders</p>
            </div>
            <a href="<?php echo baseUrl('/designer'); ?>" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                + New Order
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <?php if (empty($orders)): ?>
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <div class="text-6xl mb-4">📦</div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">No orders yet</h2>
                <p class="text-gray-600 mb-6">You haven't placed any orders yet. Start by designing your custom water bottle labels.</p>
                <a href="<?php echo baseUrl('/designer'); ?>" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Start Designing
                </a>
            </div>
        <?php else: ?>
            <!-- Orders Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Order #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Event Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Event Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($orders as $order): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-blue-600">
                                        <a href="<?php echo baseUrl('/orders/' . $order['id']); ?>" class="hover:underline">
                                            <?php echo htmlspecialchars($order['order_number']); ?>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <span class="capitalize"><?php echo htmlspecialchars(str_replace('_', ' ', $order['event_type'])); ?></span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full <?php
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
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                        Tk. <?php echo number_format($order['total_price'], 2); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?php echo formatDate($order['event_date'], 'M d, Y'); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?php echo formatDate($order['created_at'], 'M d, Y'); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="<?php echo baseUrl('/orders/' . $order['id']); ?>" class="text-blue-600 hover:text-blue-800 font-semibold">
                                            View Details →
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
                <div class="mt-8 flex justify-center items-center gap-2">
                    <?php if ($pagination['current_page'] > 1): ?>
                        <a href="<?php echo baseUrl('/orders?page=' . ($pagination['current_page'] - 1)); ?>" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                            ← Previous
                        </a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <a href="<?php echo baseUrl('/orders?page=' . $i); ?>" class="px-4 py-2 border rounded-lg <?php echo $i == $pagination['current_page'] ? 'bg-blue-600 text-white' : 'hover:bg-gray-50'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                        <a href="<?php echo baseUrl('/orders?page=' . ($pagination['current_page'] + 1)); ?>" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                            Next →
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<style>
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background-color: #f9fafb;
    padding: 1rem 1.5rem;
    text-align: left;
    font-size: 0.75rem;
    font-weight: 600;
    color: #4b5563;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #e5e7eb;
}

td {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
}

tbody tr:hover {
    background-color: #f9fafb;
}

.capitalize {
    text-transform: capitalize;
}
</style>
