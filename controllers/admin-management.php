<?php
declare(strict_types=1);
ob_start();

include_once("../includes/Session.php");
include_once("../config/Database.php");

class AdminManagement
{
    private mysqli $db;

    public function __construct(Database $database)
    {
        $this->db = $database->getConnection();
    }

    public function getAllAdmins(): array
    {
        if (Session::get('role') !== 'super_admin') {
            return [];
        }

        $sql = "SELECT user_id, username, role, created_at, updated_at FROM account ORDER BY created_at DESC";
        $result = $this->db->query($sql);
        
        if (!$result) {
            return [];
        }

        $admins = [];
        while ($row = $result->fetch_assoc()) {
            $admins[] = $row;
        }
        return $admins;
    }

    public function addAdmin(string $username, string $password, string $role = 'admin'): array
    {
        if (Session::get('role') !== 'super_admin') {
            return ['success' => false, 'message' => 'ไม่มีสิทธิ์ในการเพิ่มบัญชีผู้ดูแล'];
        }

        $username = trim($username);
        $password = trim($password);
        $role = trim($role);

        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน'];
        }

        if (strlen($username) < 3 || strlen($username) > 100) {
            return ['success' => false, 'message' => 'ชื่อผู้ใช้ต้องมีความยาว 3-100 ตัวอักษร'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร'];
        }

        if (!in_array($role, ['super_admin', 'admin'])) {
            $role = 'admin';
        }

        $checkSql = "SELECT user_id FROM account WHERE username = ?";
        $checkStmt = $this->db->prepare($checkSql);
        if (!$checkStmt) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในระบบ'];
        }

        $checkStmt->bind_param('s', $username);
        if (!$checkStmt->execute()) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการดำเนินการ'];
        }

        $result = $checkStmt->get_result();
        if ($result->num_rows > 0) {
            $checkStmt->close();
            return ['success' => false, 'message' => 'ชื่อผู้ใช้นี้มีอยู่แล้ว'];
        }
        $checkStmt->close();

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $insertSql = "INSERT INTO account (username, password, role) VALUES (?, ?, ?)";
        $insertStmt = $this->db->prepare($insertSql);
        if (!$insertStmt) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในระบบ'];
        }

        $insertStmt->bind_param('sss', $username, $hashedPassword, $role);
        if (!$insertStmt->execute()) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการเพิ่มบัญชีผู้ดูแลระบบ'];
        }

        $insertStmt->close();
        return ['success' => true, 'message' => 'เพิ่มบัญชีผู้ดูแลระบบสำเร็จ'];
    }

    public function updateAdminPassword(int $userId, string $newPassword): array
    {
        $newPassword = trim($newPassword);

        if (empty($newPassword)) {
            return ['success' => false, 'message' => 'กรุณากรอกรหัสผ่านใหม่'];
        }

        if (strlen($newPassword) < 6) {
            return ['success' => false, 'message' => 'รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร'];
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        $sql = "UPDATE account SET password = ? WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในระบบ'];
        }

        $stmt->bind_param('si', $hashedPassword, $userId);
        if (!$stmt->execute()) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการอัปเดตรหัสผ่าน'];
        }

        $stmt->close();
        return ['success' => true, 'message' => 'อัปเดตรหัสผ่านสำเร็จ'];
    }

    public function deleteAdmin(int $userId): array
    {
        if (Session::get('role') !== 'super_admin') {
            return ['success' => false, 'message' => 'ไม่มีสิทธิ์ในการลบบัญชีผู้ดูแล'];
        }

        $currentUserId = Session::get('login', null);
        if ($currentUserId === $userId) {
            return ['success' => false, 'message' => 'ไม่สามารถลบบัญชีผู้ใช้ของคุณเองได้'];
        }

        $checkSql = "SELECT user_id FROM account WHERE user_id = ?";
        $checkStmt = $this->db->prepare($checkSql);
        if (!$checkStmt) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในระบบ'];
        }

        $checkStmt->bind_param('i', $userId);
        if (!$checkStmt->execute()) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการดำเนินการ'];
        }

        $result = $checkStmt->get_result();
        if ($result->num_rows === 0) {
            $checkStmt->close();
            return ['success' => false, 'message' => 'ไม่พบบัญชีผู้ดูแลระบบ'];
        }
        $checkStmt->close();

        $deleteSql = "DELETE FROM account WHERE user_id = ?";
        $deleteStmt = $this->db->prepare($deleteSql);
        if (!$deleteStmt) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในระบบ'];
        }

        $deleteStmt->bind_param('i', $userId);
        if (!$deleteStmt->execute()) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการลบบัญชีผู้ดูแลระบบ'];
        }

        $deleteStmt->close();
        return ['success' => true, 'message' => 'ลบบัญชีผู้ดูแลระบบสำเร็จ'];
    }

    public function changeAdminRole(int $userId, string $newRole): array
    {
        if (Session::get('role') !== 'super_admin') {
            return ['success' => false, 'message' => 'ไม่มีสิทธิ์ในการเปลี่ยนบทบาท'];
        }

        $currentUserId = Session::get('login', null);
        if ($currentUserId === $userId) {
            return ['success' => false, 'message' => 'ไม่สามารถเปลี่ยนบทบาทของคุณเองได้'];
        }

        $newRole = trim($newRole);
        if (!in_array($newRole, ['super_admin', 'admin'])) {
            return ['success' => false, 'message' => 'บทบาทไม่ถูกต้อง'];
        }

        $checkSql = "SELECT user_id FROM account WHERE user_id = ?";
        $checkStmt = $this->db->prepare($checkSql);
        if (!$checkStmt) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในระบบ'];
        }

        $checkStmt->bind_param('i', $userId);
        if (!$checkStmt->execute()) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการดำเนินการ'];
        }

        $result = $checkStmt->get_result();
        if ($result->num_rows === 0) {
            $checkStmt->close();
            return ['success' => false, 'message' => 'ไม่พบบัญชีผู้ดูแลระบบ'];
        }
        $checkStmt->close();

        $updateSql = "UPDATE account SET role = ? WHERE user_id = ?";
        $updateStmt = $this->db->prepare($updateSql);
        if (!$updateStmt) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในระบบ'];
        }

        $updateStmt->bind_param('si', $newRole, $userId);
        if (!$updateStmt->execute()) {
            return ['success' => false, 'message' => 'เกิดข้อผิดพลาดในการอัปเดตบทบาท'];
        }

        $updateStmt->close();
        return ['success' => true, 'message' => 'เปลี่ยนบทบาทสำเร็จ'];
    }

    public function getAdminById(int $userId): ?array
    {
        $sql = "SELECT user_id, username, created_at, updated_at FROM account WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $userId);
        if (!$stmt->execute()) {
            return null;
        }

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');

    if (!Session::has('login')) {
        echo json_encode(['success' => false, 'message' => 'ไม่ได้รับการยืนยัน']);
        exit;
    }

    try {
        $db = Database::getInstance();
        $adminMgmt = new AdminManagement($db);
        $action = $_POST['action'] ?? '';

        $response = ['success' => false, 'message' => 'ไม่รู้จักการกระทำ'];

        if ($action === 'add') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'admin';
            $response = $adminMgmt->addAdmin($username, $password, $role);
        } elseif ($action === 'updatePassword') {
            $userId = (int)($_POST['user_id'] ?? 0);
            $newPassword = $_POST['new_password'] ?? '';
            $response = $adminMgmt->updateAdminPassword($userId, $newPassword);
        } elseif ($action === 'delete') {
            $userId = (int)($_POST['user_id'] ?? 0);
            $response = $adminMgmt->deleteAdmin($userId);
        } elseif ($action === 'changeRole') {
            $userId = (int)($_POST['user_id'] ?? 0);
            $newRole = $_POST['new_role'] ?? 'admin';
            $response = $adminMgmt->changeAdminRole($userId, $newRole);
        }

        echo json_encode($response);
        exit;
    } catch (Throwable $e) {
        echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
        exit;
    }
}
?>
