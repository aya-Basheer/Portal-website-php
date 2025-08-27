<?php
declare(strict_types=1);

namespace App\Middleware;

class AuthMiddleware
{
    public static function handle(array $roles = []): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Unauthorized"]);
            exit;
        }

        if (!empty($roles) && !in_array($_SESSION['user']['role'], $roles)) {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Forbidden"]);
            exit;
        }
    }
}
