<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-gray-900">Analytics</h1>
            <p class="text-gray-600 mt-2">View business metrics and performance analytics</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Date Range Selector -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <div class="flex gap-4 flex-wrap">
                <a href="<?php echo baseUrl('/admin/analytics?range=7days'); ?>" class="px-4 py-2 rounded-lg <?php echo $dateRange === '7days' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900'; ?>">
                    Last 7 Days
                </a>
                <a href="<?php echo baseUrl('/admin/analytics?range=30days'); ?>" class="px-4 py-2 rounded-lg <?php echo $dateRange === '30days' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900'; ?>">
                    Last 30 Days
                </a>
                <a href="<?php echo baseUrl('/admin/analytics?range=90days'); ?>" class="px-4 py-2 rounded-lg <?php echo $dateRange === '90days' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900'; ?>">
                    Last 90 Days
                </a>
                <a href="<?php echo baseUrl('/admin/analytics?range=year'); ?>" class="px-4 py-2 rounded-lg <?php echo $dateRange === 'year' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900'; ?>">
                    Last Year
                </a>
                <button onclick="downloadCSV()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    📥 Export CSV
                </button>
            </div>
            <p class="text-gray-600 text-sm mt-4">
                Showing data from <?php echo formatDate($startDate, 'M d, Y'); ?> to <?php echo formatDate($endDate, 'M d, Y'); ?>
            </p>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Total Orders</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $analytics['total_orders']; ?></p>
                <p class="text-gray-500 text-xs mt-2">In selected period</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Total Revenue</p>
                <p class="text-3xl font-bold text-green-600 mt-2">Tk. <?php echo number_format($analytics['total_revenue'], 0); ?></p>
                <p class="text-gray-500 text-xs mt-2">Completed orders</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Avg Order Value</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">Tk. <?php echo number_format($analytics['average_order_value'], 0); ?></p>
                <p class="text-gray-500 text-xs mt-2">Average per order</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Completion Rate</p>
                <p class="text-3xl font-bold text-purple-600 mt-2">
                    <?php
                    $rate = $analytics['total_orders'] > 0
                        ? round(($analytics['completed_orders'] / $analytics['total_orders']) * 100)
                        : 0;
                    echo $rate;
                    ?>%
                </p>
                <p class="text-gray-500 text-xs mt-2"><?php echo $analytics['completed_orders']; ?> completed</p>
            </div>
        </div>

        <!-- Customer Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Total Customers</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $analytics['total_customers']; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">New Customers</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $newCustomers; ?></p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Repeat Customers</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $repeatCustomers; ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Orders by Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-6">Orders by Status</h2>
                <div class="space-y-4">
                    <?php foreach ($statusBreakdown as $status => $data): ?>
                        <?php if ($data['count'] > 0): ?>
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($data['label']); ?></p>
                                </div>
                                <div class="flex-1 mx-4">
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <?php
                                        $maxCount = max(array_column($statusBreakdown, 'count'));
                                        $percentage = $maxCount > 0 ? ($data['count'] / $maxCount * 100) : 0;
                                        ?>
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                                    </div>
                                </div>
                                <p class="text-sm font-semibold text-gray-900 w-12 text-right"><?php echo $data['count']; ?></p>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Top Event Types -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-6">Top Event Types</h2>
                <div class="space-y-4">
                    <?php foreach ($topEventTypes as $event): ?>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <div>
                                <p class="font-semibold text-gray-900 capitalize"><?php echo htmlspecialchars(str_replace('_', ' ', $event['event_type'])); ?></p>
                                <p class="text-sm text-gray-600"><?php echo $event['count']; ?> orders</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">Tk. <?php echo number_format($event['revenue'], 0); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Daily Revenue Trend -->
        <div class="bg-white rounded-lg shadow p-6 mb-12">
            <h2 class="text-lg font-semibold mb-6">Revenue Trend</h2>
            <div style="height: 300px; background: #f9fafb; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                <p class="text-gray-600">Chart visualization would go here (integrate Chart.js)</p>
            </div>
            <?php if (!empty($dailyRevenue)): ?>
                <table class="w-full mt-6">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Orders</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach (array_reverse($dailyRevenue) as $day): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm"><?php echo formatDate($day['date'], 'M d, Y'); ?></td>
                                <td class="px-6 py-4 text-sm font-semibold"><?php echo $day['orders']; ?></td>
                                <td class="px-6 py-4 text-sm font-semibold">Tk. <?php echo number_format($day['revenue'], 0); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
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
</style>

<script>
function downloadCSV() {
    AquaWish.ajax.post('/admin/analytics/export', JSON.stringify({
        format: 'csv'
    }), function(err, response) {
        if (!err && response.success) {
            AquaWish.message.success('Export started');
        } else {
            AquaWish.message.error('Failed to export data');
        }
    });
}
</script>
