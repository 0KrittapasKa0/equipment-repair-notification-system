<?php
declare(strict_types=1);
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    include_once("../includes/Session.php");
    include_once("../config/Database.php");
    include_once("admin-management.php");
    
    $output = ob_get_clean();
    if (!empty($output)) {
        echo json_encode(['success' => false, 'message' => 'Output buffer มีข้อมูล: ' . substr($output, 0, 100)]);
        exit();
    }
} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
    exit();
}
?>
