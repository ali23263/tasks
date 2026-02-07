<?php
namespace App\Controllers;

use App\Middleware\Auth;
use Exception;

class OrderController extends BaseController
{
    public function index(): void
    {
        $user = Auth::requireAuth();

        if (in_array($user['role'], ['admin', 'picker'])) {
            $stmt = $this->db->query(
                'SELECT o.*, u.name as user_name, u.email as user_email
                 FROM orders o
                 LEFT JOIN users u ON o.user_id = u.id
                 ORDER BY o.created_at DESC'
            );
        } else {
            $stmt = $this->db->prepare(
                'SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC'
            );
            $stmt->execute([$user['sub']]);
        }

        $this->json($stmt->fetchAll());
    }

    public function show(int $id): void
    {
        $user = Auth::requireAuth();

        $stmt = $this->db->prepare(
            'SELECT o.*, u.name as user_name, u.email as user_email
             FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             WHERE o.id = ?'
        );
        $stmt->execute([$id]);
        $order = $stmt->fetch();

        if (!$order) {
            throw new Exception('Order not found', 404);
        }

        // Customers can only see their own orders
        if ($user['role'] === 'customer' && $order['user_id'] != $user['sub']) {
            throw new Exception('Forbidden', 403);
        }

        // Get order items
        $stmt = $this->db->prepare('SELECT * FROM order_items WHERE order_id = ?');
        $stmt->execute([$id]);
        $order['items'] = $stmt->fetchAll();

        $this->json($order);
    }

    public function store(): void
    {
        $user = Auth::requireAuth();
        $data = $this->input();

        // Get cart items
        $stmt = $this->db->prepare(
            'SELECT ci.*, p.name, p.price, p.stock
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.user_id = ?'
        );
        $stmt->execute([$user['sub']]);
        $cartItems = $stmt->fetchAll();

        if (empty($cartItems)) {
            throw new Exception('Cart is empty', 400);
        }

        $total = 0;
        foreach ($cartItems as $item) {
            if ($item['quantity'] > $item['stock']) {
                throw new Exception("Not enough stock for {$item['name']}", 400);
            }
            $total += $item['price'] * $item['quantity'];
        }

        $discount = 0;
        $promoCodeId = null;

        // Apply promo code
        if (!empty($data['promo_code'])) {
            $promo = $this->validatePromo($data['promo_code']);
            if ($promo) {
                $promoCodeId = $promo['id'];
                if ($promo['type'] === 'percent') {
                    $discount = $total * ($promo['value'] / 100);
                } else {
                    $discount = min($promo['value'], $total);
                }
            }
        }

        $finalTotal = max(0, $total - $discount);

        $this->db->beginTransaction();
        try {
            // Create order
            $stmt = $this->db->prepare(
                'INSERT INTO orders (user_id, status, total, discount, promo_code_id, address, phone)
                 VALUES (?, ?, ?, ?, ?, ?, ?) RETURNING *'
            );
            $stmt->execute([
                $user['sub'],
                'pending',
                $finalTotal,
                $discount,
                $promoCodeId,
                $data['address'] ?? '',
                $data['phone'] ?? '',
            ]);
            $order = $stmt->fetch();

            // Create order items and update stock
            foreach ($cartItems as $item) {
                $stmt = $this->db->prepare(
                    'INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([$order['id'], $item['product_id'], $item['name'], $item['price'], $item['quantity']]);

                $stmt = $this->db->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
                $stmt->execute([$item['quantity'], $item['product_id']]);
            }

            // Clear cart
            $stmt = $this->db->prepare('DELETE FROM cart_items WHERE user_id = ?');
            $stmt->execute([$user['sub']]);

            // Update promo code usage
            if ($promoCodeId) {
                $stmt = $this->db->prepare('UPDATE promo_codes SET used_count = used_count + 1 WHERE id = ?');
                $stmt->execute([$promoCodeId]);
            }

            $this->db->commit();

            // Get order items
            $stmt = $this->db->prepare('SELECT * FROM order_items WHERE order_id = ?');
            $stmt->execute([$order['id']]);
            $order['items'] = $stmt->fetchAll();

            $this->json($order, 201);
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateStatus(int $id): void
    {
        $user = Auth::requireRole('admin', 'picker');
        $data = $this->input();
        $status = $data['status'] ?? '';

        if (!in_array($status, ['pending', 'processing', 'completed', 'cancelled'])) {
            throw new Exception('Invalid status', 400);
        }

        $stmt = $this->db->prepare('UPDATE orders SET status = ? WHERE id = ? RETURNING *');
        $stmt->execute([$status, $id]);
        $order = $stmt->fetch();

        if (!$order) {
            throw new Exception('Order not found', 404);
        }

        $this->json($order);
    }

    private function validatePromo(string $code): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM promo_codes WHERE code = ? AND active = true'
        );
        $stmt->execute([$code]);
        $promo = $stmt->fetch();

        if (!$promo) return null;

        if ($promo['expires_at'] && strtotime($promo['expires_at']) < time()) {
            return null;
        }

        if ($promo['max_uses'] !== null && $promo['used_count'] >= $promo['max_uses']) {
            return null;
        }

        return $promo;
    }
}
