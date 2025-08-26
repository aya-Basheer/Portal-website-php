<?php
namespace App\Controllers;

class HealthController {
    public function index(): void {
        echo json_encode([
            "status" => "ok",
            "app"    => "event-backend",
            "time"   => date('c')
        ]);
        exit;
    }
}
