<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <!-- Total Orders Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Orders</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $totalOrders; ?></p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <span class="text-blue-600 text-xl">📦</span>
            </div>
        </div>
    </div>

    <!-- Pending Orders Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Pending Orders</p>
                <p class="text-3xl font-bold text-yellow-600 mt-2"><?php echo $pendingOrders; ?></p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <span class="text-yellow-600 text-xl">⏳</span>
            </div>
        </div>
    </div>

    <!-- Completed Orders Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Completed Orders</p>
                <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $completedOrders; ?></p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <span class="text-green-600 text-xl">✓</span>
            </div>
        </div>
    </div>

    <!-- Total Revenue Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Revenue</p>
                <p class="text-3xl font-bold text-purple-600 mt-2">Tk. <?php echo number_format($totalRevenue, 0); ?></p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <span class="text-purple-600 text-xl">💰</span>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Orders by Status -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Orders by Status</h3>
        <div class="space-y-4">
            <?php foreach ($statusCounts as $status => $data): ?>
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm text-gray-600"><?php echo $data['label']; ?></p>
                    </div>
                    <div class="w-32 bg-gray-200 rounded-full h-2">
                        <?php $maxCount = max(array_column($statusCounts, 'count'));
                        $percentage = $maxCount > 0 ? ($data['count'] / $maxCount * 100) : 0; ?>
                        <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                    </div>
                    <div class="w-12 text-right">
                        <p class="text-sm font-semibold"><?php echo $data['count']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Customer Growth -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Key Metrics</h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center pb-4 border-b">
                <span class="text-gray-600">Total Customers</span>
                <span class="text-2xl font-bold"><?php echo $totalCustomers; ?></span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b">
                <span class="text-gray-600">Avg Order Value</span>
                <span class="text-2xl font-bold">Tk. <?php echo number_format($totalOrders > 0 ? $totalRevenue / $totalOrders : 0, 0); ?></span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Completion Rate</span>
                <span class="text-2xl font-bold"><?php echo $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100) : 0; ?>%</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-4">Recent Orders</h3>
    <?php if (empty($recentOrders)): ?>
        <p class="text-gray-500 text-center py-8">No orders yet</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($recentOrders as $order): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium"><?php echo htmlspecialchars($order['order_number']); ?></td>
                            <td class="px-6 py-4 text-sm"><?php echo htmlspecialchars(EVENT_TYPES[$order['event_type']] ?? $order['event_type']); ?></td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full <?php
                                    echo match($order['status']) {
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        'designing', 'printing' => 'bg-blue-100 text-blue-800',
                                        'approved' => 'bg-purple-100 text-purple-800',
                                        default => 'bg-yellow-100 text-yellow-800'
                                    };
                                ?>">
                                    <?php echo htmlspecialchars(ORDER_STATUSES[$order['status']] ?? $order['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium">Tk. <?php echo number_format($order['total_price'], 2); ?></td>
                            <td class="px-6 py-4 text-sm"><?php echo formatDate($order['created_at'], 'M d, Y'); ?></td>
                            <td class="px-6 py-4 text-sm">
                                <a href="<?php echo baseUrl('/admin/orders/' . $order['id']); ?>" class="text-blue-600 hover:text-blue-800">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
