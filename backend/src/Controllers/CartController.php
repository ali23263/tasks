<?php
namespace App\Controllers;

use App\Middleware\Auth;
use Exception;

class CartController extends BaseController
{
    public function index(): void
    {
        $user = Auth::requireAuth();
        $stmt = $this->db->prepare(
            'SELECT ci.*, p.name, p.price, p.image, p.stock
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.user_id = ?
             ORDER BY ci.created_at'
        );
        $stmt->execute([$user['sub']]);

        $this->json($stmt->fetchAll());
    }

    public function add(): void
    {
        $user = Auth::requireAuth();
        $data = $this->input();
        $productId = (int)($data['product_id'] ?? 0);
        $quantity = (int)($data['quantity'] ?? 1);

        if ($productId <= 0) {
            throw new Exception('Product ID required', 400);
        }

        $stmt = $this->db->prepare(
            'INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)
             ON CONFLICT (user_id, product_id)
             DO UPDATE SET quantity = cart_items.quantity + EXCLUDED.quantity
             RETURNING *'
        );
        $stmt->execute([$user['sub'], $productId, $quantity]);

        $this->json($stmt->fetch(), 201);
    }

    public function update(int $productId): void
    {
        $user = Auth::requireAuth();
        $data = $this->input();
        $quantity = (int)($data['quantity'] ?? 1);

        if ($quantity <= 0) {
            // Remove item if quantity is 0
            $stmt = $this->db->prepare('DELETE FROM cart_items WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$user['sub'], $productId]);
            $this->json(['message' => 'Removed']);
            return;
        }

        $stmt = $this->db->prepare(
            'UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ? RETURNING *'
        );
        $stmt->execute([$quantity, $user['sub'], $productId]);

        $this->json($stmt->fetch());
    }

    public function remove(int $productId): void
    {
        $user = Auth::requireAuth();
        $stmt = $this->db->prepare('DELETE FROM cart_items WHERE user_id = ? AND product_id = ?');
        $stmt->execute([$user['sub'], $productId]);

        $this->json(['message' => 'Removed']);
    }

    public function sync(): void
    {
        $user = Auth::requireAuth();
        $data = $this->input();
        $items = $data['items'] ?? [];

        foreach ($items as $item) {
            $productId = (int)($item['product_id'] ?? 0);
            $quantity = (int)($item['quantity'] ?? 1);

            if ($productId > 0 && $quantity > 0) {
                $stmt = $this->db->prepare(
                    'INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)
                     ON CONFLICT (user_id, product_id)
                     DO UPDATE SET quantity = GREATEST(cart_items.quantity, EXCLUDED.quantity)'
                );
                $stmt->execute([$user['sub'], $productId, $quantity]);
            }
        }

        // Return updated cart
        $this->index();
    }
}
