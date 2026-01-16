<?php
declare(strict_types=1);

class DateTimeFormatter
{
    private static ?DateTimeFormatter $instance = null;
    private DateTimeZone $timezone;
    private DateTime $dateTime;

    private function __construct(string $timezone = 'Asia/Bangkok')
    {
        $this->timezone = new DateTimeZone($timezone);
        $this->dateTime = new DateTime('now', $this->timezone);
    }

    public static function getInstance(string $timezone = 'Asia/Bangkok'): self
    {
        if (self::$instance === null) {
            self::$instance = new self($timezone);
        }
        return self::$instance;
    }

    public function getFormattedDate(): string
    {
        return $this->dateTime->format('Y/m/d');
    }

    public function getFormattedTime(): string
    {
        return $this->dateTime->format('H:i:s.v');
    }
}
?>