<?php
/**
 * Order Controller
 * Handles customer order creation, listing, and tracking
 */

class OrderController extends Controller {
    public function create() {
        if (!Auth::check()) {
            return $this->redirect(baseUrl('/login?redirect=/orders/create'));
        }

        $draftId = $this->getParam('draft_id');
        $draft = null;

        if ($draftId) {
            $draft = Draft::find($draftId);
            if (!$draft || $draft['user_id'] != Auth::userId()) {
                return $this->redirect(baseUrl('/designer'));
            }
        }

        $db = Database::getInstance();
        $bottleSizes = $db->select('pricing', ['item_type' => 'bottle_size'])->getAll();

        return $this->view('customer/orders/create', [
            'pageTitle' => 'Create Order',
            'draft' => $draft,
            'bottleSizes' => $bottleSizes ?? []
        ]);
    }

    public function store() {
        if (!Auth::check() || !$this->isPost()) {
            return $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $data = $this->getJsonBody() ?? $this->getAllParams();
        $userId = Auth::userId();

        $validator = Validator::make($data, [
            'event_type' => 'required|in:wedding,walima,holud,birthday,corporate,milad,islamic_event,anniversary,custom_event',
            'event_date' => 'required|date',
            'delivery_date' => 'required|date',
            'location' => 'required|min:3',
            'bottle_size' => 'required',
            'quantity' => 'required|numeric|min:1'
        ]);

        if (!$validator->validate()) {
            return $this->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $db = Database::getInstance();

        // Generate order number
        $orderNumber = generateOrderNumber();

        // Calculate total price
        $bottlePricing = $db->select('pricing', ['item_type' => 'bottle_size', 'parameter' => $data['bottle_size']])->single();
        $unitPrice = $bottlePricing['price'] ?? 30;
        $subtotal = $unitPrice * $data['quantity'];

        // Create order
        $orderData = [
            'user_id' => $userId,
            'order_number' => $orderNumber,
            'event_type' => $data['event_type'],
            'event_date' => $data['event_date'],
            'delivery_date' => $data['delivery_date'],
            'location' => $data['location'],
            'status' => 'new',
            'total_price' => $subtotal,
            'payment_status' => 'pending',
            'notes' => $data['notes'] ?? null
        ];

        $order = Order::create($orderData);

        // Add order item
        $itemData = [
            'order_id' => $order['id'],
            'bottle_size' => $data['bottle_size'],
            'quantity' => $data['quantity'],
            'unit_price' => $unitPrice,
            'subtotal' => $subtotal
        ];

        $db->insert('order_items', $itemData);

        // Add order details if provided
        if (!empty($data['bride_name']) || !empty($data['host_name'])) {
            $detailsData = [
                'order_id' => $order['id'],
                'bride_name' => $data['bride_name'] ?? null,
                'groom_name' => $data['groom_name'] ?? null,
                'family_name' => $data['family_name'] ?? null,
                'host_name' => $data['host_name'] ?? null,
                'greeting_message' => $data['greeting_message'] ?? null,
                'special_instructions' => $data['special_instructions'] ?? null,
                'color_preferences' => $data['color_preferences'] ?? null
            ];

            $db->insert('order_details', $detailsData);
        }

        // Link draft if provided
        if (!empty($data['draft_id'])) {
            $draft = Draft::find($data['draft_id']);
            if ($draft && $draft['user_id'] == $userId) {
                $draft->fill(['order_id' => $order['id']])->save();
            }
        }

        return $this->json([
            'success' => true,
            'message' => 'Order created successfully',
            'order_id' => $order['id'],
            'order_number' => $orderNumber,
            'redirect' => baseUrl('/orders/' . $order['id'])
        ]);
    }

    public function list() {
        if (!Auth::check()) {
            return $this->redirect(baseUrl('/login?redirect=/orders'));
        }

        $userId = Auth::userId();
        $db = Database::getInstance();

        $page = (int)($this->getParam('page') ?? 1);
        $perPage = 10;

        $result = Order::paginate(['user_id' => $userId], $page, $perPage);

        return $this->view('customer/orders/list', [
            'pageTitle' => 'My Orders',
            'orders' => $result['data'] ?? [],
            'pagination' => $result['pagination'] ?? []
        ]);
    }

    public function show($id) {
        if (!Auth::check()) {
            return $this->redirect(baseUrl('/login'));
        }

        $order = Order::find($id);
        if (!$order || $order['user_id'] != Auth::userId()) {
            http_response_code(404);
            return $this->view('customer/orders/404', ['pageTitle' => 'Order Not Found']);
        }

        $db = Database::getInstance();
        $items = $db->select('order_items', ['order_id' => $id])->getAll();
        $details = $db->select('order_details', ['order_id' => $id])->single();
        $statusLogs = $db->select('order_status_logs', ['order_id' => $id], ['created_at' => 'DESC'])->getAll();

        return $this->view('customer/orders/show', [
            'pageTitle' => 'Order ' . $order['order_number'],
            'order' => $order,
            'items' => $items ?? [],
            'details' => $details,
            'statusLogs' => $statusLogs ?? []
        ]);
    }

    public function update($id) {
        if (!Auth::check() || !$this->isPut()) {
            return $this->json(['success' => false], 400);
        }

        $order = Order::find($id);
        if (!$order || $order['user_id'] != Auth::userId()) {
            return $this->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        $data = $this->getJsonBody();

        // Only allow updates to certain fields before approval
        if (in_array($order['status'], ['new', 'pending_review'])) {
            if (!empty($data['location'])) {
                $order->fill(['location' => $data['location']])->save();
            }
        }

        return $this->json([
            'success' => true,
            'message' => 'Order updated'
        ]);
    }

    public function cancel($id) {
        if (!Auth::check() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $order = Order::find($id);
        if (!$order || $order['user_id'] != Auth::userId()) {
            return $this->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        // Only allow cancellation before printing
        $cancellableStatuses = ['new', 'pending_review', 'under_review', 'awaiting_approval'];
        if (!in_array($order['status'], $cancellableStatuses)) {
            return $this->json([
                'success' => false,
                'message' => 'Order cannot be cancelled at this stage'
            ], 400);
        }

        $order->fill(['status' => 'cancelled'])->save();

        // Log status change
        $db = Database::getInstance();
        $db->insert('order_status_logs', [
            'order_id' => $id,
            'old_status' => $order['status'],
            'new_status' => 'cancelled',
            'changed_by_id' => null,
            'note' => 'Cancelled by customer'
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Order cancelled successfully'
        ]);
    }
}
