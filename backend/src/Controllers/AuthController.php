<?php
namespace App\Controllers;

use App\Middleware\Auth;
use Exception;

class AuthController extends BaseController
{
    public function register(): void
    {
        $data = $this->input();
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $name = trim($data['name'] ?? '');

        if (empty($email) || empty($password) || empty($name)) {
            throw new Exception('All fields are required', 400);
        }

        // Check if email exists
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            throw new Exception('Email already registered', 409);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?) RETURNING id');
        $stmt->execute([$email, $hash, $name, 'customer']);
        $row = $stmt->fetch();

        $user = ['id' => $row['id'], 'email' => $email, 'name' => $name, 'role' => 'customer'];
        $token = Auth::generateToken($user);

        $this->json(['user' => $user, 'token' => $token], 201);
    }

    public function login(): void
    {
        $data = $this->input();
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($email) || empty($password)) {
            throw new Exception('Email and password required', 400);
        }

        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            throw new Exception('Invalid credentials', 401);
        }

        unset($user['password']);
        $token = Auth::generateToken($user);

        $this->json(['user' => $user, 'token' => $token]);
    }

    public function me(): void
    {
        $auth = Auth::requireAuth();
        $stmt = $this->db->prepare('SELECT id, email, name, role, created_at FROM users WHERE id = ?');
        $stmt->execute([$auth['sub']]);
        $user = $stmt->fetch();

        if (!$user) {
            throw new Exception('User not found', 404);
        }

        $this->json($user);
    }
}
