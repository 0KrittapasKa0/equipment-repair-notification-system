<?php
declare(strict_types=1);

class StatusConvert
{
    private const STATUS_MAP = [
        0 => ['text' => 'text-warning', 'bg' => 'bg-warning', 'label' => 'รอดำเนินการ'],
        1 => ['text' => 'text-success', 'bg' => 'bg-success', 'label' => 'แก้ไขแล้ว'],
        2 => ['text' => 'text-danger', 'bg' => 'bg-danger', 'label' => 'ไม่สามารถแก้ไขได้']
    ];

    public function textColor(int $status): string
    {
        return self::STATUS_MAP[$status]['text'] ?? 'text-secondary';
    }

    public function backgroundColor(int $status): string
    {
        return self::STATUS_MAP[$status]['bg'] ?? 'bg-secondary';
    }

    public function convertText(int $status): string
    {
        return self::STATUS_MAP[$status]['label'] ?? 'ไม่ทราบสถานะ';
    }
}
?>