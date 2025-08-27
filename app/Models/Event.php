<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Event {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM events ORDER BY event_date ASC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }



    
    public function create(array $data): int {
        $stmt = $this->db->prepare("INSERT INTO events (title, location, event_date, target_audience, event_type) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['title'],
            $data['location'],
            $data['event_date'],
            $data['target_audience'] ?? null,
            $data['event_type'] ?? null
        ]);
        return (int)$this->db->lastInsertId();
    }



    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE events SET title=?, location=?, event_date=?, target_audience=?, event_type=? WHERE id=?");
        return $stmt->execute([
            $data['title'],
            $data['location'],
            $data['event_date'],
            $data['target_audience'] ?? null,
            $data['event_type'] ?? null,
            $id
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM events WHERE id=?");
        return $stmt->execute([$id]);
    }



    public function getEventWithSpeakers($id) {
    $stmt = $this->db->prepare("
        SELECT e.id, e.name, e.type, e.date, e.location, e.audience,
               s.id AS speaker_id, s.name AS speaker_name, s.bio AS speaker_bio
        FROM events e
        LEFT JOIN event_speakers es ON e.id = es.event_id
        LEFT JOIN speakers s ON es.speaker_id = s.id
        WHERE e.id = :id
    ");
    $stmt->execute(['id' => $id]);
    $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);//لتفدي جلب بيانات غير ضرورية

    if (!$rows) return null;

    $event = [
        "id" => $rows[0]['id'],
        "name" => $rows[0]['name'],
        "type" => $rows[0]['type'],
        "date" => $rows[0]['date'],
        "location" => $rows[0]['location'],
        "audience" => $rows[0]['audience'],
        "speakers" => []
    ];

    foreach ($rows as $row) {
        if ($row['speaker_id']) {
            $event['speakers'][] = [
                "id" => $row['speaker_id'],
                "name" => $row['speaker_name'],
                "bio" => $row['speaker_bio']
            ];
        }
    }

    return $event;
}

}
