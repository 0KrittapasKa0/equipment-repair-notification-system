<?php
declare(strict_types=1);

include_once("../config/Database.php");

$db = Database::getInstance();
$conn = $db->getConnection();
$sql = "SELECT id, name, room_number, report_date, report_time, status FROM report";
$params = [];
$types = '';

if (isset($_GET['search'])) {
    $conditions = [];
    
    if (!empty($_GET['nameInformant'] ?? '')) {
        $conditions[] = "name LIKE ?";
        $params[] = '%' . htmlspecialchars(trim($_GET['nameInformant']), ENT_QUOTES, 'UTF-8') . '%';
        $types .= 's';
    }
    
    if (!empty($_GET['roomNumber'] ?? '')) {
        $conditions[] = "room_number LIKE ?";
        $params[] = '%' . htmlspecialchars(trim($_GET['roomNumber']), ENT_QUOTES, 'UTF-8') . '%';
        $types .= 's';
    }
    
    if (!empty($_GET['status'] ?? '')) {
        $status = (int)$_GET['status'];
        if (in_array($status, [0, 1, 2], true)) {
            $conditions[] = "status = ?";
            $params[] = $status;
            $types .= 'i';
        }
    }
    
    if (!empty($_GET['startDate'] ?? '') && !empty($_GET['endDate'] ?? '')) {
        $startDate = htmlspecialchars(trim($_GET['startDate']), ENT_QUOTES, 'UTF-8');
        $endDate = htmlspecialchars(trim($_GET['endDate']), ENT_QUOTES, 'UTF-8');
        $conditions[] = "report_date BETWEEN ? AND ?";
        $params[] = $startDate;
        $params[] = $endDate;
        $types .= 'ss';
    } elseif (!empty($_GET['startDate'] ?? '')) {
        $startDate = htmlspecialchars(trim($_GET['startDate']), ENT_QUOTES, 'UTF-8');
        $conditions[] = "report_date >= ?";
        $params[] = $startDate;
        $types .= 's';
    } elseif (!empty($_GET['endDate'] ?? '')) {
        $endDate = htmlspecialchars(trim($_GET['endDate']), ENT_QUOTES, 'UTF-8');
        $conditions[] = "report_date <= ?";
        $params[] = $endDate;
        $types .= 's';
    }
    
    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
}

$sql .= " ORDER BY report_date DESC LIMIT 1000";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . htmlspecialchars($conn->error));
}

if (!empty($params)) {
    array_unshift($params, $types);
    call_user_func_array([$stmt, 'bind_param'], $params);
}

if (!$stmt->execute()) {
    die("Execute Error: " . htmlspecialchars($stmt->error));
}

$result = $stmt->get_result();
$stmt->close();
?>