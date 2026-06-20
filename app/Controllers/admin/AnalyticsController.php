<?php
/**
 * Analytics Controller
 * Handles admin analytics and reporting
 */

class AnalyticsController extends Controller {
    public function index() {
        if (!Auth::check() || !Auth::isAdmin()) {
            return $this->redirect(baseUrl('/admin/login'));
        }

        $db = Database::getInstance();
        $dateRange = $this->getParam('range') ?? '30days';
        $startDate = $this->getParam('start_date');
        $endDate = $this->getParam('end_date');

        // Calculate date range
        if ($dateRange === 'custom' && $startDate && $endDate) {
            $start = new DateTime($startDate);
            $end = new DateTime($endDate);
        } else {
            $end = new DateTime();
            $start = clone $end;

            switch ($dateRange) {
                case '7days':
                    $start->modify('-7 days');
                    break;
                case '30days':
                    $start->modify('-30 days');
                    break;
                case '90days':
                    $start->modify('-90 days');
                    break;
                case 'year':
                    $start->modify('-1 year');
                    break;
            }
        }

        $startStr = $start->format('Y-m-d');
        $endStr = $end->format('Y-m-d');

        // Fetch analytics data
        $analytics = [
            'total_orders' => 0,
            'total_revenue' => 0,
            'total_customers' => 0,
            'pending_orders' => 0,
            'completed_orders' => 0,
            'average_order_value' => 0,
            'conversion_rate' => 0
        ];

        // Total orders in period
        $result = $db->raw(
            'SELECT COUNT(*) as count FROM orders WHERE created_at >= ? AND created_at <= ?',
            [$startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->single();
        $analytics['total_orders'] = $result['count'] ?? 0;

        // Total revenue
        $result = $db->raw(
            'SELECT SUM(total_price) as total FROM orders WHERE status = ? AND created_at >= ? AND created_at <= ?',
            ['completed', $startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->single();
        $analytics['total_revenue'] = $result['total'] ?? 0;

        // Completed orders
        $result = $db->raw(
            'SELECT COUNT(*) as count FROM orders WHERE status = ? AND created_at >= ? AND created_at <= ?',
            ['completed', $startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->single();
        $analytics['completed_orders'] = $result['count'] ?? 0;

        // Pending orders
        $result = $db->raw(
            'SELECT COUNT(*) as count FROM orders WHERE status = ? AND created_at >= ? AND created_at <= ?',
            ['new', $startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->single();
        $analytics['pending_orders'] = $result['count'] ?? 0;

        // Unique customers
        $result = $db->raw(
            'SELECT COUNT(DISTINCT user_id) as count FROM orders WHERE created_at >= ? AND created_at <= ?',
            [$startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->single();
        $analytics['total_customers'] = $result['count'] ?? 0;

        // Average order value
        if ($analytics['total_orders'] > 0) {
            $result = $db->raw(
                'SELECT AVG(total_price) as avg FROM orders WHERE created_at >= ? AND created_at <= ?',
                [$startStr . ' 00:00:00', $endStr . ' 23:59:59']
            )->single();
            $analytics['average_order_value'] = $result['avg'] ?? 0;
        }

        // Orders by status
        $statusBreakdown = [];
        foreach (ORDER_STATUSES as $status => $label) {
            $result = $db->raw(
                'SELECT COUNT(*) as count FROM orders WHERE status = ? AND created_at >= ? AND created_at <= ?',
                [$status, $startStr . ' 00:00:00', $endStr . ' 23:59:59']
            )->single();
            $statusBreakdown[$status] = [
                'label' => $label,
                'count' => $result['count'] ?? 0
            ];
        }

        // Daily revenue trend
        $dailyRevenue = $db->raw(
            'SELECT DATE(created_at) as date, SUM(total_price) as revenue, COUNT(*) as orders
             FROM orders
             WHERE status = ? AND created_at >= ? AND created_at <= ?
             GROUP BY DATE(created_at)
             ORDER BY date ASC',
            ['completed', $startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->getAll();

        // Top event types
        $topEventTypes = $db->raw(
            'SELECT event_type, COUNT(*) as count, SUM(total_price) as revenue
             FROM orders
             WHERE created_at >= ? AND created_at <= ?
             GROUP BY event_type
             ORDER BY count DESC
             LIMIT 10',
            [$startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->getAll();

        // Customer stats
        $newCustomers = $db->raw(
            'SELECT COUNT(DISTINCT id) as count FROM users WHERE created_at >= ? AND created_at <= ?',
            [$startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->single();

        $repeatCustomers = $db->raw(
            'SELECT COUNT(*) as count FROM (
                SELECT user_id FROM orders
                WHERE created_at >= ? AND created_at <= ?
                GROUP BY user_id HAVING COUNT(*) > 1
            ) as repeat',
            [$startStr . ' 00:00:00', $endStr . ' 23:59:59']
        )->single();

        return $this->view('admin/analytics/index', [
            'pageTitle' => 'Analytics',
            'analytics' => $analytics,
            'statusBreakdown' => $statusBreakdown,
            'dailyRevenue' => $dailyRevenue ?? [],
            'topEventTypes' => $topEventTypes ?? [],
            'newCustomers' => $newCustomers['count'] ?? 0,
            'repeatCustomers' => $repeatCustomers['count'] ?? 0,
            'dateRange' => $dateRange,
            'startDate' => $startStr,
            'endDate' => $endStr
        ]);
    }

    public function export() {
        if (!Auth::check() || !Auth::isAdmin() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $data = $this->getJsonBody() ?? $this->getAllParams();
        $format = $data['format'] ?? 'csv';

        $db = Database::getInstance();
        $orders = $db->select('orders', [], ['created_at' => 'DESC'])->getAll();

        if ($format === 'csv') {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename=orders_' . date('Y-m-d') . '.csv');

            $fp = fopen('php://output', 'w');

            // Header
            fputcsv($fp, ['Order #', 'Customer ID', 'Event Type', 'Status', 'Total', 'Date']);

            // Data
            foreach ($orders as $order) {
                fputcsv($fp, [
                    $order['order_number'],
                    $order['user_id'],
                    $order['event_type'],
                    $order['status'],
                    $order['total_price'],
                    $order['created_at']
                ]);
            }

            fclose($fp);
            exit;
        }

        return $this->json(['success' => false, 'message' => 'Invalid format'], 400);
    }
}
