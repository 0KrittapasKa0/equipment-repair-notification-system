<?php
declare(strict_types=1);

include_once("../config/Database.php");
include_once("../includes/DateTimeFormatter.php");

class Report
{
    private mysqli $db;
    private string $name;
    private string $serial_number;
    private string $device_type;
    private string $room_number;
    private string $image;
    private string $description;
    private string $date;
    private string $time;

    public function __construct(string $name, string $serial_number, string $device_type, string $room_number, string $image, string $description)
    {
        $dateFormatter = DateTimeFormatter::getInstance();
        $database = Database::getInstance();
        $this->db = $database->getConnection();
        
        $this->name = htmlspecialchars(trim($name), ENT_QUOTES, 'UTF-8');
        $this->serial_number = htmlspecialchars(trim($serial_number), ENT_QUOTES, 'UTF-8');
        $this->device_type = htmlspecialchars(trim($device_type), ENT_QUOTES, 'UTF-8');
        $this->room_number = htmlspecialchars(trim($room_number), ENT_QUOTES, 'UTF-8');
        $this->image = htmlspecialchars(trim($image), ENT_QUOTES, 'UTF-8');
        $this->description = htmlspecialchars(trim($description), ENT_QUOTES, 'UTF-8');
        $this->date = $dateFormatter->getFormattedDate();
        $this->time = $dateFormatter->getFormattedTime();
    }

    public function insert(): bool
    {
        $sql = "INSERT INTO report (name, serial_number, device_type, room_number, image, description, report_date, report_time, status, inspector, date_fix) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>เกิดข้อผิดพลาดในการเตรียมคำสั่ง!</div>";
            return false;
        }

        $status = 0;
        $inspector = '';
        $dateTime = $this->date . ' 00:00:00';
        
        $stmt->bind_param('ssssssssiis', $this->name, $this->serial_number, $this->device_type, $this->room_number, $this->image, $this->description, $this->date, $this->time, $status, $inspector, $dateTime);
        
        if ($stmt->execute()) {
            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>ดำเนินการสำเร็จ</div>";
            $stmt->close();
            return true;
        } else {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>ดำเนินการล้มเหลว เกิดข้อผิดพลาด: " . htmlspecialchars($stmt->error) . "</div>";
            $stmt->close();
            return false;
        }
    }
}
?>