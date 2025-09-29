<?php // app/Controllers/ReportController.php
require_once __DIR__ . '/../Models/DailyStatus.php';
require_once __DIR__ . '/../Models/Student.php';

class ReportController {
  public static function classReport() {
    $class = $_GET['class'] ?? '';
    $date = $_GET['date'] ?? (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
    $rows = DailyStatus::todayByClass($class, $date);
    include __DIR__ . '/../views/report.php';
  }
}
