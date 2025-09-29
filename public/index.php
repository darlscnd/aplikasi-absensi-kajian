<?php // public/index.php
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/ReportController.php';
require_once __DIR__ . '/../app/Controllers/WebhookController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/webhook') {
  header('Content-Type: application/json');
  WebhookController::handle();
} elseif ($path === '/report') {
  ReportController::classReport();
} else {
  DashboardController::show();
}
