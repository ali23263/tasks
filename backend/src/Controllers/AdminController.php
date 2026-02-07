<?php
namespace App\Controllers;

use App\Middleware\Auth;
use Exception;

class AdminController extends BaseController
{
    public function stats(): void
    {
        Auth::requireRole('admin');

        $totalSales = $this->db->query("SELECT COALESCE(SUM(total), 0) as total FROM orders WHERE status != 'cancelled'")->fetch()['total'];
        $totalOrders = $this->db->query("SELECT COUNT(*) as count FROM orders")->fetch()['count'];
        $totalCustomers = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'")->fetch()['count'];
        $totalProducts = $this->db->query("SELECT COUNT(*) as count FROM products")->fetch()['count'];

        $recentOrders = $this->db->query(
            "SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5"
        )->fetchAll();

        $ordersByStatus = $this->db->query(
            "SELECT status, COUNT(*) as count FROM orders GROUP BY status"
        )->fetchAll();

        $this->json([
            'total_sales' => (float) $totalSales,
            'total_orders' => (int) $totalOrders,
            'total_customers' => (int) $totalCustomers,
            'total_products' => (int) $totalProducts,
            'recent_orders' => $recentOrders,
            'orders_by_status' => $ordersByStatus,
        ]);
    }

    public function users(): void
    {
        Auth::requireRole('admin');
        $stmt = $this->db->query('SELECT id, email, name, role, created_at FROM users ORDER BY created_at DESC');
        $this->json($stmt->fetchAll());
    }

    public function updateUser(int $id): void
    {
        Auth::requireRole('admin');
        $data = $this->input();

        $role = $data['role'] ?? null;
        if ($role && !in_array($role, ['customer', 'admin', 'picker'])) {
            throw new Exception('Invalid role', 400);
        }

        $fields = [];
        $params = [];

        if (isset($data['name'])) {
            $fields[] = 'name = ?';
            $params[] = $data['name'];
        }
        if ($role) {
            $fields[] = 'role = ?';
            $params[] = $role;
        }

        if (empty($fields)) {
            throw new Exception('No fields to update', 400);
        }

        $params[] = $id;
        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ? RETURNING id, email, name, role, created_at';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $user = $stmt->fetch();

        if (!$user) {
            throw new Exception('User not found', 404);
        }

        $this->json($user);
    }
}
