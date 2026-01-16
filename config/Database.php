<?php
declare(strict_types=1);

class Database
{
    private static ?self $instance = null;
    private mysqli $connect;

    public function __construct()
    {
        $servername = getenv('DB_HOST') ?: 'localhost';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASS') ?: '';
        $dbname = getenv('DB_NAME') ?: 'repair_notification_system';

        $this->connect = new mysqli(hostname: $servername, username: $username, password: $password, database: $dbname);
        if ($this->connect->connect_error) {
            die('Connection failed: ' . $this->connect->connect_error);
        }
        $this->connect->set_charset('utf8mb4');
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): mysqli
    {
        return $this->connect;
    }

    public function query(string $sql): mixed
    {
        return $this->connect->query($sql);
    }

    public function prepare(string $sql): mysqli_stmt|false
    {
        return $this->connect->prepare($sql);
    }

    public function close(): void
    {
        if ($this->connect && $this->connect->ping()) {
            $this->connect->close();
        }
    }
}
?>