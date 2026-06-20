<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-gray-900">Welcome back, <?php echo htmlspecialchars($user['name']); ?></h1>
            <p class="text-gray-600 mt-2">Manage your account and track your orders</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <!-- Total Orders -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Orders</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $statistics['total_orders']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-blue-600 text-xl">📦</span>
                    </div>
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Pending Orders</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-2"><?php echo $statistics['pending_orders']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <span class="text-yellow-600 text-xl">⏳</span>
                    </div>
                </div>
            </div>

            <!-- Completed Orders -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Completed Orders</p>
                        <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $statistics['completed_orders']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="text-green-600 text-xl">✓</span>
                    </div>
                </div>
            </div>

            <!-- Total Spent -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Spent</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2">Tk. <?php echo number_format($statistics['total_spent'], 0); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <span class="text-purple-600 text-xl">💰</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <a href="<?php echo baseUrl('/designer'); ?>" class="bg-blue-600 text-white p-6 rounded-lg shadow hover:shadow-lg transition text-center">
                <div class="text-3xl mb-2">🎨</div>
                <h3 class="font-semibold mb-1">Start New Design</h3>
                <p class="text-sm text-blue-100">Create a new label design</p>
            </a>
            <a href="<?php echo baseUrl('/orders'); ?>" class="bg-green-600 text-white p-6 rounded-lg shadow hover:shadow-lg transition text-center">
                <div class="text-3xl mb-2">📋</div>
                <h3 class="font-semibold mb-1">View All Orders</h3>
                <p class="text-sm text-green-100">See all your orders</p>
            </a>
            <a href="<?php echo baseUrl('/account/profile'); ?>" class="bg-purple-600 text-white p-6 rounded-lg shadow hover:shadow-lg transition text-center">
                <div class="text-3xl mb-2">👤</div>
                <h3 class="font-semibold mb-1">Edit Profile</h3>
                <p class="text-sm text-purple-100">Manage account settings</p>
            </a>
        </div>

        <!-- Recent Orders -->
        <?php if (!empty($recentOrders)): ?>
            <div class="bg-white rounded-lg shadow p-6 mb-12">
                <div class="flex justify-between items-center mb-6 pb-4 border-b">
                    <h2 class="text-lg font-semibold">Recent Orders</h2>
                    <a href="<?php echo baseUrl('/orders'); ?>" class="text-blue-600 hover:text-blue-800">View All →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Order #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Event Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($recentOrders as $order): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-blue-600">
                                        <a href="<?php echo baseUrl('/orders/' . $order['id']); ?>">
                                            <?php echo htmlspecialchars($order['order_number']); ?>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm capitalize"><?php echo htmlspecialchars(str_replace('_', ' ', $order['event_type'])); ?></td>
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
                                            <?php echo htmlspecialchars(statusLabel($order['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold">Tk. <?php echo number_format($order['total_price'], 2); ?></td>
                                    <td class="px-6 py-4 text-sm"><?php echo formatDate($order['created_at'], 'M d, Y'); ?></td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="<?php echo baseUrl('/orders/' . $order['id']); ?>" class="text-blue-600 hover:text-blue-800">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Account Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Account Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Phone</label>
                    <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">WhatsApp Number</label>
                    <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($user['whatsapp_number']); ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Member Since</label>
                    <p class="text-gray-900 font-semibold mt-1"><?php echo formatDate($user['created_at'], 'F d, Y'); ?></p>
                </div>
            </div>
            <div class="mt-6 flex gap-4">
                <a href="<?php echo baseUrl('/account/profile'); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Edit Profile
                </a>
                <a href="<?php echo baseUrl('/account/security'); ?>" class="bg-gray-200 text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Change Password
                </a>
            </div>
        </div>
    </div>
</div>

<style>
table {
    width: 100%;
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
