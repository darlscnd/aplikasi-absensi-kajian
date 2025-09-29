<?php // app/Models/DailyStatus.php
require_once __DIR__ . '/../db.php';
class DailyStatus {
  public static function setStatus($student_id, $date, $has_menstruation, $source = 'rfid', $notes = null) {
    $sql = 'INSERT INTO daily_status (student_id, status_date, has_menstruation, source, notes)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE has_menstruation = VALUES(has_menstruation), source = VALUES(source), notes = VALUES(notes)';
    $stmt = DB::conn()->prepare($sql);
    $stmt->execute([$student_id, $date, $has_menstruation ? 1 : 0, $source, $notes]);
  }
  public static function countToday($date) {
    $stmt = DB::conn()->prepare('SELECT COUNT(*) as c FROM daily_status WHERE status_date = ? AND has_menstruation = 1');
    $stmt->execute([$date]);
    return $stmt->fetch()['c'] ?? 0;
  }
  public static function daysInMonthByStudent($student_id, $month, $year) {
    $stmt = DB::conn()->prepare('SELECT COUNT(*) as c FROM daily_status WHERE student_id = ? AND has_menstruation = 1 AND MONTH(status_date) = ? AND YEAR(status_date) = ?');
    $stmt->execute([$student_id, $month, $year]);
    return $stmt->fetch()['c'] ?? 0;
  }
  public static function todayByClass($class, $date) {
    $sql = 'SELECT s.id, s.first_name, s.last_name, s.class_name, ds.has_menstruation
            FROM students s
            LEFT JOIN daily_status ds ON ds.student_id = s.id AND ds.status_date = ?
            WHERE s.class_name = ? AND s.active = 1
            ORDER BY s.last_name, s.first_name';
    $stmt = DB::conn()->prepare($sql);
    $stmt->execute([$date, $class]);
    return $stmt->fetchAll();
  }
}
