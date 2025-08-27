<?php
namespace App\Controllers;

use App\Core\Database;

class EventSpeakerController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index(array $params): void {
        $event_id = (int)$params['id'];
        $stmt = $this->db->prepare("
            SELECT s.id, s.name 
            FROM speakers s
            JOIN event_speakers es ON s.id = es.speaker_id
            WHERE es.event_id = ?
        ");
        $stmt->execute([$event_id]);
        echo json_encode(["status"=>"ok","data"=>$stmt->fetchAll()]);
        exit;
    }

    public function attach(array $params, array $data): void {
        $event_id = (int)$params['id'];
        $speaker_id = (int)$data['speaker_id'];

        $stmt = $this->db->prepare("INSERT IGNORE INTO event_speakers (event_id, speaker_id) VALUES (?, ?)");
        $stmt->execute([$event_id, $speaker_id]);
        echo json_encode(["status"=>"ok","success"=>true]);
        exit;
    }

    public function detach(array $params): void {
        $event_id = (int)$params['id'];// save from sql injection
        $speaker_id = (int)$params['speaker_id'];

        $stmt = $this->db->prepare("DELETE FROM event_speakers WHERE event_id=? AND speaker_id=?");
        $stmt->execute([$event_id, $speaker_id]);
        echo json_encode(["status"=>"ok","success"=>true]);
        exit;
    }
}
