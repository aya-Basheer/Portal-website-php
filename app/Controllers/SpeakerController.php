<?php
namespace App\Controllers;

use App\Models\Speaker;

class SpeakerController {
    private Speaker $speaker;

    public function __construct() {
        $this->speaker = new Speaker();
    }

    public function index(): void {
        echo json_encode([
            "status"=>"ok",
            "data"=>$this->speaker->getAll()
        ]);
        exit;
    }

    public function create(array $data): void {
        $id = $this->speaker->create($data['name']);
        echo json_encode(["status"=>"ok","id"=>$id]);
        exit;
    }

    public function delete(array $params): void {
        $id = (int)($params['id'] ?? 0);
        $success = $this->speaker->delete($id);
        echo json_encode(["status"=>"ok","success"=>$success]);
        exit;
    }
}
