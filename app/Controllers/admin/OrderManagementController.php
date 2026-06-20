<?php
/**
 * Admin Order Management Controller
 * Handles admin order management operations
 */

class OrderManagementController extends Controller {
    public function index() {
        if (!Auth::check() || !Auth::isAdmin()) {
            return $this->redirect(baseUrl('/admin/login'));
        }

        $db = Database::getInstance();
        $page = (int)($this->getParam('page') ?? 1);
        $status = $this->getParam('status');
        $perPage = 20;

        $conditions = [];
        if ($status && in_array($status, array_keys(ORDER_STATUSES))) {
            $conditions['status'] = $status;
        }

        $result = Order::paginate($conditions, $page, $perPage);

        return $this->view('admin/orders/index', [
            'pageTitle' => 'Order Management',
            'orders' => $result['data'] ?? [],
            'pagination' => $result['pagination'] ?? [],
            'currentStatus' => $status,
            'statuses' => ORDER_STATUSES
        ]);
    }

    public function show($id) {
        if (!Auth::check() || !Auth::isAdmin()) {
            return $this->redirect(baseUrl('/admin/login'));
        }

        $order = Order::find($id);
        if (!$order) {
            http_response_code(404);
            return $this->view('admin/orders/404', ['pageTitle' => 'Order Not Found']);
        }

        $db = Database::getInstance();
        $customer = User::find($order['user_id']);
        $items = $db->select('order_items', ['order_id' => $id])->getAll();
        $details = $db->select('order_details', ['order_id' => $id])->single();
        $statusLogs = $db->select('order_status_logs', ['order_id' => $id], ['created_at' => 'DESC'])->getAll();
        $media = $db->select('media', ['order_id' => $id])->getAll();
        $designFiles = $db->select('design_files', ['order_id' => $id])->getAll();

        return $this->view('admin/orders/show', [
            'pageTitle' => 'Order ' . $order['order_number'],
            'order' => $order,
            'customer' => $customer,
            'items' => $items ?? [],
            'details' => $details,
            'statusLogs' => $statusLogs ?? [],
            'media' => $media ?? [],
            'designFiles' => $designFiles ?? [],
            'statuses' => ORDER_STATUSES
        ]);
    }

    public function updateStatus($id) {
        if (!Auth::check() || !Auth::isAdmin() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $data = $this->getJsonBody() ?? $this->getAllParams();
        $order = Order::find($id);

        if (!$order) {
            return $this->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        $newStatus = $data['status'] ?? null;
        if (!$newStatus || !in_array($newStatus, array_keys(ORDER_STATUSES))) {
            return $this->json(['success' => false, 'message' => 'Invalid status'], 400);
        }

        $oldStatus = $order['status'];
        $order->fill(['status' => $newStatus])->save();

        // Log the status change
        $db = Database::getInstance();
        $db->insert('order_status_logs', [
            'order_id' => $id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by_id' => Auth::userId(),
            'note' => $data['note'] ?? null
        ]);

        // Create notification for customer
        $notification = Notification::create([
            'user_id' => $order['user_id'],
            'type' => 'status_update',
            'title' => 'Order Status Updated',
            'message' => 'Your order ' . $order['order_number'] . ' status has been updated to ' . ORDER_STATUSES[$newStatus],
            'related_order_id' => $id
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Order status updated',
            'new_status' => $newStatus
        ]);
    }

    public function assignDesigner($id) {
        if (!Auth::check() || !Auth::isAdmin() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $data = $this->getJsonBody() ?? $this->getAllParams();
        $order = Order::find($id);

        if (!$order) {
            return $this->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        $designerId = $data['designer_id'] ?? null;
        if (!$designerId) {
            return $this->json(['success' => false, 'message' => 'Designer ID required'], 400);
        }

        $order->fill(['assigned_designer_id' => $designerId])->save();

        return $this->json([
            'success' => true,
            'message' => 'Designer assigned successfully'
        ]);
    }

    public function uploadFile($id) {
        if (!Auth::check() || !Auth::isAdmin() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $order = Order::find($id);
        if (!$order) {
            return $this->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        $file = $this->getFile('file');
        if (!$file) {
            return $this->json(['success' => false, 'message' => 'No file provided'], 400);
        }

        // Validate file
        $allowedMimes = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpg'];
        if (!in_array($file['type'], $allowedMimes)) {
            return $this->json(['success' => false, 'message' => 'Invalid file type'], 400);
        }

        $fileName = uniqid('design_') . '_' . basename($file['name']);
        $uploadPath = UPLOADS_PATH . '/designs/' . $fileName;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $db = Database::getInstance();
            $db->insert('design_files', [
                'order_id' => $id,
                'file_type' => pathinfo($fileName, PATHINFO_EXTENSION),
                'file_path' => '/uploads/designs/' . $fileName,
                'file_name' => $file['name'],
                'file_size' => $file['size'],
                'uploaded_by_id' => Auth::userId()
            ]);

            return $this->json([
                'success' => true,
                'message' => 'File uploaded successfully'
            ]);
        }

        return $this->json([
            'success' => false,
            'message' => 'Failed to upload file'
        ], 500);
    }

    public function delete($id) {
        if (!Auth::check() || !Auth::isAdmin() || !$this->isDelete()) {
            return $this->json(['success' => false], 400);
        }

        $order = Order::find($id);
        if (!$order) {
            return $this->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        if ($order->delete()) {
            return $this->json(['success' => true, 'message' => 'Order deleted']);
        }

        return $this->json(['success' => false, 'message' => 'Failed to delete order'], 500);
    }

    public function bulkUpdateStatus() {
        if (!Auth::check() || !Auth::isAdmin() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $data = $this->getJsonBody() ?? $this->getAllParams();
        $orderIds = $data['order_ids'] ?? [];
        $newStatus = $data['status'] ?? null;

        if (empty($orderIds) || !$newStatus) {
            return $this->json(['success' => false, 'message' => 'Invalid input'], 400);
        }

        $db = Database::getInstance();
        $updated = 0;

        foreach ($orderIds as $orderId) {
            $order = Order::find($orderId);
            if ($order) {
                $oldStatus = $order['status'];
                $order->fill(['status' => $newStatus])->save();

                $db->insert('order_status_logs', [
                    'order_id' => $orderId,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'changed_by_id' => Auth::userId(),
                    'note' => 'Bulk status update'
                ]);

                $updated++;
            }
        }

        return $this->json([
            'success' => true,
            'message' => $updated . ' orders updated'
        ]);
    }
}
