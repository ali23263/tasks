<?php
namespace App\Controllers;

use App\Middleware\Auth;
use Exception;

class PromoController extends BaseController
{
    public function index(): void
    {
        Auth::requireRole('admin');
        $stmt = $this->db->query('SELECT * FROM promo_codes ORDER BY created_at DESC');
        $this->json($stmt->fetchAll());
    }

    public function store(): void
    {
        Auth::requireRole('admin');
        $data = $this->input();

        $type = $data['type'] ?? 'percent';
        $value = (float)($data['value'] ?? 0);
        $maxUses = isset($data['max_uses']) && $data['max_uses'] !== '' ? (int)$data['max_uses'] : null;
        $expiresAt = $data['expires_at'] ?? null;

        if (!in_array($type, ['percent', 'fixed'])) {
            throw new Exception('Invalid type', 400);
        }
        if ($value <= 0) {
            throw new Exception('Value must be positive', 400);
        }

        // Generate code if not provided
        $code = strtoupper($data['code'] ?? $this->generateCode());

        $stmt = $this->db->prepare(
            'INSERT INTO promo_codes (code, type, value, expires_at, max_uses) VALUES (?, ?, ?, ?, ?) RETURNING *'
        );
        $stmt->execute([$code, $type, $value, $expiresAt, $maxUses]);

        $this->json($stmt->fetch(), 201);
    }

    public function validate(): void
    {
        $data = $this->input();
        $code = $data['code'] ?? '';

        $stmt = $this->db->prepare('SELECT * FROM promo_codes WHERE code = ? AND active = true');
        $stmt->execute([$code]);
        $promo = $stmt->fetch();

        if (!$promo) {
            throw new Exception('Invalid promo code', 404);
        }

        if ($promo['expires_at'] && strtotime($promo['expires_at']) < time()) {
            throw new Exception('Promo code expired', 400);
        }

        if ($promo['max_uses'] !== null && $promo['used_count'] >= $promo['max_uses']) {
            throw new Exception('Promo code usage limit reached', 400);
        }

        $this->json([
            'valid' => true,
            'type' => $promo['type'],
            'value' => $promo['value'],
        ]);
    }

    public function delete(int $id): void
    {
        Auth::requireRole('admin');
        $stmt = $this->db->prepare('DELETE FROM promo_codes WHERE id = ?');
        $stmt->execute([$id]);

        $this->json(['message' => 'Deleted']);
    }

    private function generateCode(int $length = 8): string
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $code;
    }
}
