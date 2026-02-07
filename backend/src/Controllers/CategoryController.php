<?php
namespace App\Controllers;

use App\Middleware\Auth;
use Exception;

class CategoryController extends BaseController
{
    public function index(): void
    {
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY name');
        $this->json($stmt->fetchAll());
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
        $stmt = $this->db->prepare('INSERT INTO categories (name, slug) VALUES (?, ?) RETURNING *');
        $stmt->execute([$name, $slug]);

        $this->json($stmt->fetch(), 201);
    }

    public function update(int $id): void
    {
        Auth::requireRole('admin');
        $data = $this->input();
        $name = trim($data['name'] ?? '');

        if (empty($name)) {
            throw new Exception('Name is required', 400);
        }

        $slug = $this->slugify($name);
        $stmt = $this->db->prepare('UPDATE categories SET name = ?, slug = ? WHERE id = ? RETURNING *');
        $stmt->execute([$name, $slug, $id]);
        $category = $stmt->fetch();

        if (!$category) {
            throw new Exception('Category not found', 404);
        }

        $this->json($category);
    }

    public function delete(int $id): void
    {
        Auth::requireRole('admin');
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = ?');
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
