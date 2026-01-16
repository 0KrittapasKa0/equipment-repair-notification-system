<?php
declare(strict_types=1);

class SecurityValidator
{
    public static function sanitizeInput($data)
    {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeOutput(string $data): string
    {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isValidURL(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public static function isNumeric($value): bool
    {
        return is_numeric($value) && (int) $value > 0;
    }

    public static function isValidLength(string $text, int $min = 1, int $max = 255): bool
    {
        $length = strlen(trim($text));
        return $length >= $min && $length <= $max;
    }

    public static function getPost(string $key, mixed $default = '', bool $sanitize = true): mixed
    {
        if (!isset($_POST[$key])) {
            return $default;
        }
        $value = $_POST[$key];
        return $sanitize ? self::sanitizeInput($value) : $value;
    }

    public static function getGet(string $key, mixed $default = '', bool $sanitize = true): mixed
    {
        if (!isset($_GET[$key])) {
            return $default;
        }
        $value = $_GET[$key];
        return $sanitize ? self::sanitizeInput($value) : $value;
    }
}
?>