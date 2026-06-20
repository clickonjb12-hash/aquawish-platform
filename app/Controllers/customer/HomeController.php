<?php
/**
 * Home Controller
 * Handles public website pages
 */

class HomeController extends Controller {
    public function index() {
        $db = Database::getInstance();

        $stats = [
            'total_orders' => count($db->select('orders')->getAll()),
            'total_customers' => count($db->select('users')->getAll()),
            'completed_orders' => count($db->select('orders', ['status' => 'completed'])->getAll())
        ];

        $templates = Template::active();
        if (is_array($templates)) {
            $templates = array_slice($templates, 0, 6);
        }

        return $this->view('customer/home/index', [
            'pageTitle' => 'Home',
            'stats' => $stats,
            'featuredTemplates' => $templates
        ]);
    }
}
