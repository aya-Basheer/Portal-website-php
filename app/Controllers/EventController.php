<?php
namespace App\Controllers;

use App\Models\Event;

class EventController {
    private Event $event;

    public function __construct() {
        $this->event = new Event();
    }

    public function index(): void {
        echo json_encode([
            "status"=>"ok",
            "data"=>$this->event->getAll()
        ]);
        exit;
    }

    public function show(array $params): void {
        $id = (int)($params['id'] ?? 0);
        $event = $this->event->getById($id);
        if (!$event) {
            http_response_code(404);
            echo json_encode(["status"=>"error","message"=>"Event not found"]);
            exit;
        }
        echo json_encode(["status"=>"ok","data"=>$event]);
        exit;
    }
public function create(array $data): void {
    // 1إنشاء الفعالية
    $eventId = $this->event->create($data);

    // 2 التحقق من المتحدثين إذا تم إرسالهم
    if (!empty($data['speakers']) && is_array($data['speakers'])) {
        $speakerController = new \App\Controllers\EventSpeakerController();
        $speakerModel = new \App\Models\Speaker();

        foreach ($data['speakers'] as $speakerName) {
            $speakerName = trim($speakerName);
            if (!$speakerName) continue;

            // 2a️ تحقق إذا المتحدث موجود مسبقاً
            $speakerId = $speakerModel->getByName($speakerName);
            if (!$speakerId) {
                // إنشاء المتحدث جديد
                $speakerId = $speakerModel->create($speakerName);
            }

            // 2b️ ربط المتحدث بالفعالية
            $speakerController->attach(['id' => $eventId], ['speaker_id' => $speakerId]);
        }
    }

    echo json_encode(["status" => "ok", "id" => $eventId]);
    exit;
}


    public function update(array $params, array $data): void {
        $id = (int)($params['id'] ?? 0);
        $success = $this->event->update($id, $data);
        echo json_encode(["status"=>"ok","success"=>$success]);
        exit;
    }

    public function delete(array $params): void {
        $id = (int)($params['id'] ?? 0);
        $success = $this->event->delete($id);
        echo json_encode(["status"=>"ok","success"=>$success]);
        exit;
    }


    // App/Controllers/EventController.php
public function showById($id) {
    $eventModel = new \App\Models\Event();
    $event = $eventModel->getEventWithSpeakers($id);

    if ($event) {
        echo json_encode([
            "status" => "ok",
            "data" => $event
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Event not found"
        ]);
    }
}





public function details($id) {
    $eventModel = new \App\Models\Event();
    $event = $eventModel->getEventWithSpeakers($id);

    if ($event) {
        echo json_encode([
            "status" => "ok",
            "data" => $event
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Event not found"
        ]);
    }
}

}
