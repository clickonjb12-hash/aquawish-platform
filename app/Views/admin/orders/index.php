<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-gray-900">Order Management</h1>
            <p class="text-gray-600 mt-2">Manage and track all customer orders</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <div class="flex gap-4 flex-wrap">
                <a href="<?php echo baseUrl('/admin/orders'); ?>" class="px-4 py-2 rounded-lg <?php echo empty($currentStatus) ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900'; ?>">
                    All Orders
                </a>
                <?php foreach ($statuses as $status => $label): ?>
                    <a href="<?php echo baseUrl('/admin/orders?status=' . $status); ?>" class="px-4 py-2 rounded-lg <?php echo $currentStatus === $status ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900'; ?>">
                        <?php echo htmlspecialchars($label); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="cursor-pointer">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Order #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Customer</th>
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
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <input type="checkbox" class="order-checkbox cursor-pointer" value="<?php echo $order['id']; ?>">
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-blue-600">
                                    <a href="<?php echo baseUrl('/admin/orders/' . $order['id']); ?>" class="hover:underline">
                                        <?php echo htmlspecialchars($order['order_number']); ?>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <?php
                                    // Get customer name - would need to fetch user
                                    echo htmlspecialchars('Customer #' . $order['user_id']);
                                    ?>
                                </td>
                                <td class="px-6 py-4 text-sm capitalize">
                                    <?php echo htmlspecialchars(str_replace('_', ' ', $order['event_type'])); ?>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?php
                                        echo match($order['status']) {
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            'designing', 'printing' => 'bg-blue-100 text-blue-800',
                                            'approved' => 'bg-purple-100 text-purple-800',
                                            'new' => 'bg-gray-100 text-gray-800',
                                            default => 'bg-yellow-100 text-yellow-800'
                                        };
                                    ?>">
                                        <?php echo htmlspecialchars(ORDER_STATUSES[$order['status']] ?? $order['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold">Tk. <?php echo number_format($order['total_price'], 0); ?></td>
                                <td class="px-6 py-4 text-sm"><?php echo formatDate($order['event_date'], 'M d, Y'); ?></td>
                                <td class="px-6 py-4 text-sm"><?php echo formatDate($order['created_at'], 'M d, Y'); ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="<?php echo baseUrl('/admin/orders/' . $order['id']); ?>" class="text-blue-600 hover:text-blue-800 font-semibold">
                                        View →
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bulk Actions -->
        <div class="bg-white rounded-lg shadow p-6 mt-8 hidden" id="bulkActionsPanel">
            <div class="flex justify-between items-center">
                <span id="selectedCount">0 orders selected</span>
                <div class="flex gap-2">
                    <select id="bulkStatus" class="form-control" style="width: auto;">
                        <option value="">-- Change Status --</option>
                        <?php foreach ($statuses as $status => $label): ?>
                            <option value="<?php echo htmlspecialchars($status); ?>"><?php echo htmlspecialchars($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button onclick="applyBulkAction()" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                        Apply
                    </button>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
            <div class="mt-8 flex justify-center items-center gap-2">
                <?php if ($pagination['current_page'] > 1): ?>
                    <a href="<?php echo baseUrl('/admin/orders?page=' . ($pagination['current_page'] - 1) . ($currentStatus ? '&status=' . $currentStatus : '')); ?>" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                        ← Previous
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                    <a href="<?php echo baseUrl('/admin/orders?page=' . $i . ($currentStatus ? '&status=' . $currentStatus : '')); ?>" class="px-4 py-2 border rounded-lg <?php echo $i == $pagination['current_page'] ? 'bg-blue-600 text-white' : 'hover:bg-gray-50'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                    <a href="<?php echo baseUrl('/admin/orders?page=' . ($pagination['current_page'] + 1) . ($currentStatus ? '&status=' . $currentStatus : '')); ?>" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                        Next →
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.form-control {
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
}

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

.hidden {
    display: none !important;
}
</style>

<script>
function toggleSelectAll() {
    const checkboxes = document.querySelectorAll('.order-checkbox');
    const selectAll = document.getElementById('selectAll');
    checkboxes.forEach(cb => {
        cb.checked = selectAll.checked;
    });
    updateBulkActionsPanel();
}

function updateBulkActionsPanel() {
    const checkedCount = document.querySelectorAll('.order-checkbox:checked').length;
    const panel = document.getElementById('bulkActionsPanel');
    const countDisplay = document.getElementById('selectedCount');

    if (checkedCount > 0) {
        panel.classList.remove('hidden');
        countDisplay.textContent = checkedCount + ' order' + (checkedCount !== 1 ? 's' : '') + ' selected';
    } else {
        panel.classList.add('hidden');
    }
}

function applyBulkAction() {
    const checkedBoxes = document.querySelectorAll('.order-checkbox:checked');
    const orderIds = Array.from(checkedBoxes).map(cb => cb.value);
    const status = document.getElementById('bulkStatus').value;

    if (!status || orderIds.length === 0) {
        AquaWish.message.warning('Please select orders and a status');
        return;
    }

    AquaWish.ajax.post('/admin/orders/bulk-status', JSON.stringify({
        order_ids: orderIds,
        status: status
    }), function(err, response) {
        if (!err && response.success) {
            AquaWish.message.success(response.message);
            setTimeout(() => location.reload(), 1500);
        } else {
            AquaWish.message.error('Failed to update orders');
        }
    });
}

document.querySelectorAll('.order-checkbox').forEach(cb => {
    cb.addEventListener('change', updateBulkActionsPanel);
});
</script>
