<?php
/**
 * Admin Dashboard Controller
 * Displays admin dashboard with key metrics
 */

class DashboardController extends Controller {
    /**
     * Show dashboard
     */
    public function index() {
        // Check if user is authenticated and is admin
        if (!Auth::check() || !Auth::isAdmin()) {
            return $this->redirect(baseUrl('/admin/login'));
        }

        $db = Database::getInstance();

        // Get dashboard metrics
        $totalOrders = count($db->select('orders')->getAll());
        $pendingOrders = count($db->select('orders', ['status' => 'new'])->getAll());
        $completedOrders = count($db->select('orders', ['status' => 'completed'])->getAll());
        $totalCustomers = count($db->select('users')->getAll());

        // Get recent orders
        $recentOrders = $db->select('orders', [], ['created_at' => 'DESC'], 10)->getAll();

        // Get orders by status
        $statusCounts = [];
        foreach (ORDER_STATUSES as $status => $label) {
            $count = count($db->select('orders', ['status' => $status])->getAll());
            $statusCounts[$status] = [
                'label' => $label,
                'count' => $count
            ];
        }

        // Get revenue
        $revenueResult = $db->raw('SELECT SUM(total_price) as total FROM orders WHERE status = ?', ['completed'])->single();
        $totalRevenue = $revenueResult['total'] ?? 0;

        // Render dashboard
        echo $this->view('admin/dashboard/index', [
            'pageTitle' => 'Dashboard',
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'completedOrders' => $completedOrders,
            'totalCustomers' => $totalCustomers,
            'totalRevenue' => $totalRevenue,
            'recentOrders' => $recentOrders,
            'statusCounts' => $statusCounts
        ], 'admin');
    }
}
