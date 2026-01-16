<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

try {
    include_once("../includes/Session.php");
    echo json_encode(['success' => true, 'message' => 'Session included successfully']);
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Error including Session: ' . $e->getMessage()]);
}
?>
