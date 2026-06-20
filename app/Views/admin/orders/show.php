<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <a href="<?php echo baseUrl('/admin/orders'); ?>" class="text-blue-600 hover:text-blue-800 mb-4">← Back to Orders</a>
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Order <?php echo htmlspecialchars($order['order_number']); ?></h1>
                    <p class="text-gray-600 mt-2">Created <?php echo formatDate($order['created_at'], 'F d, Y \a\t g:i A'); ?></p>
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
                    <?php echo htmlspecialchars(ORDER_STATUSES[$order['status']] ?? $order['status']); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Customer Information -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Customer Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Name</label>
                            <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($customer['name'] ?? 'Unknown'); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Email</label>
                            <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($customer['email'] ?? ''); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Phone</label>
                            <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">WhatsApp</label>
                            <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($customer['whatsapp_number'] ?? ''); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Order Details</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Event Type</label>
                            <p class="text-gray-900 font-semibold mt-1 capitalize"><?php echo htmlspecialchars(str_replace('_', ' ', $order['event_type'])); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Event Date</label>
                            <p class="text-gray-900 font-semibold mt-1"><?php echo formatDate($order['event_date'], 'F d, Y'); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Delivery Date</label>
                            <p class="text-gray-900 font-semibold mt-1"><?php echo formatDate($order['delivery_date'], 'F d, Y'); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Location</label>
                            <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($order['location']); ?></p>
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="border-t pt-6">
                        <h3 class="font-semibold mb-4">Items</h3>
                        <div class="space-y-3">
                            <?php foreach ($items as $item): ?>
                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                    <div>
                                        <p class="font-semibold text-gray-900"><?php echo htmlspecialchars($item['bottle_size']); ?></p>
                                        <p class="text-sm text-gray-600">Quantity: <?php echo $item['quantity']; ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold">Tk. <?php echo number_format($item['subtotal'], 0); ?></p>
                                        <p class="text-sm text-gray-600">@ Tk. <?php echo number_format($item['unit_price'], 0); ?> each</p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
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
                                    <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($details['bride_name']); ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($details['groom_name'])): ?>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Groom/Person 2</label>
                                    <p class="text-gray-900 font-semibold mt-1"><?php echo htmlspecialchars($details['groom_name']); ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($details['greeting_message'])): ?>
                                <div class="md:col-span-2">
                                    <label class="text-sm font-medium text-gray-600">Message</label>
                                    <p class="text-gray-900 italic mt-1"><?php echo htmlspecialchars($details['greeting_message']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Status Timeline -->
                <div class="bg-white rounded-lg shadow p-6">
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
                                            <?php echo ORDER_STATUSES[$log['new_status']] ?? $log['new_status']; ?>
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
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h3 class="font-semibold mb-4">Actions</h3>
                    <div class="space-y-2">
                        <button onclick="openStatusModal()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Update Status
                        </button>
                        <button onclick="openAssignModal()" class="w-full bg-gray-200 text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                            Assign Designer
                        </button>
                        <button onclick="openUploadModal()" class="w-full bg-gray-200 text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                            Upload Design
                        </button>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h3 class="font-semibold mb-4">Summary</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Payment Status:</span>
                            <span class="font-semibold px-2 py-1 rounded text-xs <?php
                                echo $order['payment_status'] === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
                            ?>">
                                <?php echo ucfirst(htmlspecialchars($order['payment_status'])); ?>
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total:</span>
                            <span class="font-bold">Tk. <?php echo number_format($order['total_price'], 0); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Files -->
                <?php if (!empty($designFiles) || !empty($media)): ?>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="font-semibold mb-4">Files</h3>

                        <?php if (!empty($designFiles)): ?>
                            <div class="mb-4">
                                <p class="text-xs font-semibold text-gray-600 uppercase mb-2">Design Files</p>
                                <div class="space-y-2">
                                    <?php foreach ($designFiles as $file): ?>
                                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                            <span class="text-sm"><?php echo htmlspecialchars($file['file_name']); ?></span>
                                            <span class="text-xs text-gray-500"><?php echo ucfirst($file['file_type']); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($media)): ?>
                            <div>
                                <p class="text-xs font-semibold text-gray-600 uppercase mb-2">Media</p>
                                <div class="space-y-2">
                                    <?php foreach ($media as $file): ?>
                                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                            <span class="text-sm"><?php echo htmlspecialchars($file['file_name']); ?></span>
                                            <span class="text-xs text-gray-500"><?php echo ucfirst($file['type']); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Status Modal -->
<div id="statusModal" class="modal">
    <div class="modal-content">
        <h2 class="text-lg font-semibold mb-4">Update Order Status</h2>
        <div class="form-group mb-4">
            <label class="text-sm font-medium text-gray-600 mb-2 block">New Status</label>
            <select id="newStatus" class="form-control">
                <option value="">-- Select Status --</option>
                <?php foreach ($statuses as $status => $label): ?>
                    <option value="<?php echo htmlspecialchars($status); ?>"><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group mb-6">
            <label class="text-sm font-medium text-gray-600 mb-2 block">Note</label>
            <textarea id="statusNote" class="form-control" rows="3" placeholder="Optional note..."></textarea>
        </div>
        <div class="flex gap-2">
            <button onclick="updateStatus()" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                Update
            </button>
            <button onclick="closeModal('statusModal')" class="flex-1 bg-gray-200 text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                Cancel
            </button>
        </div>
    </div>
</div>

<style>
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 2000;
    align-items: center;
    justify-content: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: white;
    border-radius: 0.5rem;
    padding: 2rem;
    max-width: 500px;
    width: 90%;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

.form-control {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-family: inherit;
}

.form-control:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}
</style>

<script>
function openStatusModal() {
    document.getElementById('statusModal').classList.add('active');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

function updateStatus() {
    const status = document.getElementById('newStatus').value;
    const note = document.getElementById('statusNote').value;

    if (!status) {
        AquaWish.message.warning('Please select a status');
        return;
    }

    AquaWish.ajax.post('/admin/orders/<?php echo $order['id']; ?>/status', JSON.stringify({
        status: status,
        note: note
    }), function(err, response) {
        if (!err && response.success) {
            AquaWish.message.success('Order status updated');
            setTimeout(() => location.reload(), 1500);
        } else {
            AquaWish.message.error('Failed to update status');
        }
    });
}

function openAssignModal() {
    alert('Designer assignment coming soon');
}

function openUploadModal() {
    alert('Design upload coming soon');
}
</script>
