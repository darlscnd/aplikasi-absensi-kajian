<?php // app/Controllers/WebhookController.php
require_once __DIR__ . '/../Models/Student.php';
require_once __DIR__ . '/../Models/DailyStatus.php';

class WebhookController {
  public static function handle() {
    $cfg = require __DIR__ . '/../config.php';
    $secret = $_SERVER['HTTP_X_WEBHOOK_SECRET'] ?? '';
    if (!hash_equals($cfg['webhook_secret'], $secret)) {
      http_response_code(401);
      echo json_encode(['error' => 'unauthorized']);
      return;
    }

    $raw = file_get_contents('php://input');
    DB::conn()->prepare('INSERT INTO webhook_log (payload) VALUES (JSON_OBJECT("raw", ?))')->execute([$raw]);

    $data = json_decode($raw, true);
    $uid = $data['uid'] ?? null;
    $hasMenstruation = $data['has_menstruation'] ?? null; // boolean expected

    if (!$uid || !is_bool($hasMenstruation)) {
      http_response_code(400);
      echo json_encode(['error' => 'invalid payload']);
      return;
    }

    $student = Student::findByUID($uid);
    if (!$student) {
      http_response_code(404);
      echo json_encode(['error' => 'student not found']);
      return;
    }

    $today = (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
    DailyStatus::setStatus($student['id'], $today, $hasMenstruation, 'rfid');
    echo json_encode(['ok' => true, 'student_id' => $student['id'], 'date' => $today]);
  }
}
