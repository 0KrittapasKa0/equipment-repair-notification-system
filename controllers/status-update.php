<?php
declare(strict_types=1);

if (isset($_POST['status'])) {
    include_once("../config/Database.php");
    include_once("../includes/DateTimeFormatter.php");
    include_once("../includes/Session.php");
    
    $id = (int)$_POST['id'] ?? 0;
    $status = (int)$_POST['status'] ?? -1;
    $note = htmlspecialchars(trim($_POST['note'] ?? ''), ENT_QUOTES, 'UTF-8');

    if ($id <= 0 || !in_array($status, [1, 2])) {
        echo "<script>alert('ข้อมูลไม่ถูกต้อง'); window.history.back();</script>";
        exit();
    }

    $db = Database::getInstance();
    $dtf = DateTimeFormatter::getInstance();
    $inspector = Session::get('username', '');
    $dateTime = $dtf->getFormattedDate() . ' ' . $dtf->getFormattedTime();
    
    $sql = "UPDATE report SET status = ?, inspector = ?, note = ?, date_fix = ? WHERE id = ?";
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        echo "<script>alert('เกิดข้อผิดพลาดในระบบ'); window.history.back();</script>";
        exit();
    }

    $stmt->bind_param('isssi', $status, $inspector, $note, $dateTime, $id);
    if ($stmt->execute()) {
        echo "<script>alert('ดำเนินการสำเร็จ!')</script>";
    } else {
        echo "<script>alert('ดำเนินการล้มเหลว: " . htmlspecialchars($stmt->error) . "')</script>";
    }
    $stmt->close();
    header('Location: report-details?id=' . $id, true, 302);
    exit();
}
?>