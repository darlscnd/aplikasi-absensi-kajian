<?php // app/Controllers/DashboardController.php
require_once __DIR__ . '/../Models/Student.php';
require_once __DIR__ . '/../Models/DailyStatus.php';

class DashboardController {
  public static function show() {
    $date = (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
    $classes = Student::classes();
    $totalToday = DailyStatus::countToday($date);
    include __DIR__ . '/../views/layout.php';
  }
}
