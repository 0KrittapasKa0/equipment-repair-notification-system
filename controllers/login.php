<?php
declare(strict_types=1);

include_once("../includes/Session.php");

class Login
{
    private mysqli $db;

    public function __construct(Database $database)
    {
        $this->db = $database->getConnection();
    }

    public function authenticate(string $username, string $password): void
    {
        $username = trim($username);
        $password = trim($password);

        if (empty($username) || empty($password)) {
            echo "<script>alert('กรุณากรอกชื่อผู้ใช้และรหัสผ่าน'); window.history.back();</script>";
            exit();
        }

        $sql = "SELECT user_id, username, password, role FROM account WHERE username = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            echo "<script>alert('เกิดข้อผิดพลาดในระบบ'); window.history.back();</script>";
            exit();
        }

        $stmt->bind_param('s', $username);
        if (!$stmt->execute()) {
            echo "<script>alert('เกิดข้อผิดพลาดในการดำเนินการ'); window.history.back();</script>";
            exit();
        }

        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $this->login((int)$row['user_id'], $row['username'], $row['role']);
                header('Location: show-report', true, 302);
                exit();
            }
        }

        echo "<script>alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
        $stmt->close();
        exit();
    }

    private function login(int $userId, string $username, string $role): void
    {
        Session::set('username', htmlspecialchars($username, ENT_QUOTES, 'UTF-8'));
        Session::set('login', $userId);
        Session::set('role', htmlspecialchars($role, ENT_QUOTES, 'UTF-8'));
    }

    public function logout(): void
    {
        Session::destroy();
        header('Location: index', true, 302);
        exit();
    }
}
?>