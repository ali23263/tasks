<?php
namespace App\Controllers;

use PDO;

abstract class BaseController
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    protected function json(mixed $data, int $code = 200): void
    {
        http_response_code($code);
        echo json_encode($data);
    }

    protected function input(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
