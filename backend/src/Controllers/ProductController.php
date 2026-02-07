<?php
namespace App\Controllers;

use App\Middleware\Auth;
use Exception;

class ProductController extends BaseController
{
    public function index(): void
    {
        $where = ['p.active = true'];
        $params = [];

        if (!empty($_GET['category_id'])) {
            $where[] = 'p.category_id = ?';
            $params[] = (int) $_GET['category_id'];
        }

        if (!empty($_GET['search'])) {
            $where[] = '(p.name ILIKE ? OR p.description ILIKE ?)';
            $search = '%' . $_GET['search'] . '%';
            $params[] = $search;
            $params[] = $search;
        }

        if (!empty($_GET['min_price'])) {
            $where[] = 'p.price >= ?';
            $params[] = (float) $_GET['min_price'];
        }

        if (!empty($_GET['max_price'])) {
            $where[] = 'p.price <= ?';
            $params[] = (float) $_GET['max_price'];
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT p.*, c.name as category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE {$whereClause}
                ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $this->json($stmt->fetchAll());
    }

    public function show(int $id): void
    {
        $stmt = $this->db->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if (!$product) {
            throw new Exception('Product not found', 404);
        }

        $this->json($product);
    }

    public function store(): void
    {
        Auth::requireRole('admin');
        $data = $this->input();

        $name = trim($data['name'] ?? '');
        if (empty($name)) {
            throw new Exception('Name is required', 400);
        }

        $slug = $this->slugify($name);
        $stmt = $this->db->prepare(
            'INSERT INTO products (category_id, name, slug, description, price, image, stock)
             VALUES (?, ?, ?, ?, ?, ?, ?) RETURNING *'
        );
        $stmt->execute([
            $data['category_id'] ?? null,
            $name,
            $slug,
            $data['description'] ?? '',
            (float)($data['price'] ?? 0),
            $data['image'] ?? '',
            (int)($data['stock'] ?? 0),
        ]);

        $this->json($stmt->fetch(), 201);
    }

    public function update(int $id): void
    {
        Auth::requireRole('admin');
        $data = $this->input();

        $stmt = $this->db->prepare(
            'UPDATE products SET category_id = ?, name = ?, slug = ?, description = ?, price = ?, image = ?, stock = ?, active = ?
             WHERE id = ? RETURNING *'
        );
        $stmt->execute([
            $data['category_id'] ?? null,
            $data['name'] ?? '',
            $this->slugify($data['name'] ?? ''),
            $data['description'] ?? '',
            (float)($data['price'] ?? 0),
            $data['image'] ?? '',
            (int)($data['stock'] ?? 0),
            (bool)($data['active'] ?? true),
            $id,
        ]);

        $product = $stmt->fetch();
        if (!$product) {
            throw new Exception('Product not found', 404);
        }

        $this->json($product);
    }

    public function delete(int $id): void
    {
        Auth::requireRole('admin');
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);

        $this->json(['message' => 'Deleted']);
    }

    private function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9-]/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }
}
