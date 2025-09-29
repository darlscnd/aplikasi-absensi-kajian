<?php // app/Models/Student.php
require_once __DIR__ . '/../db.php';
class Student {
  public static function findByUID($uid) {
    $stmt = DB::conn()->prepare('SELECT * FROM students WHERE uid = ? AND active = 1');
    $stmt->execute([$uid]);
    return $stmt->fetch();
  }
  public static function allByClass($class) {
    $stmt = DB::conn()->prepare('SELECT * FROM students WHERE class_name = ? AND active = 1 ORDER BY last_name, first_name');
    $stmt->execute([$class]);
    return $stmt->fetchAll();
  }
  public static function classes() {
    $stmt = DB::conn()->query('SELECT DISTINCT class_name FROM students ORDER BY class_name');
    return array_map(fn($r) => $r['class_name'], $stmt->fetchAll());
  }
}
