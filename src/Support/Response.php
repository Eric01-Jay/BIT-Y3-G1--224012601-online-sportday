<?php
declare(strict_types=1);
namespace App\Support;

final class Response
{
    public static function json(array $payload, int $status = 200): void
    {
        self::status($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Sets the HTTP status. 419 is non-standard, and Apache (XAMPP) turns an unknown
     * code into "500" unless it is sent with an explicit reason phrase.
     */
    public static function status(int $code): void
    {
        if ($code === 419) header('HTTP/1.1 419 Page Expired', true, 419);
        else http_response_code($code);
    }

    /** Reads a JSON body, falling back to form POST. */
    public static function input(): array
    {
        $raw = file_get_contents('php://input') ?: '';
        $json = json_decode($raw, true);
        return is_array($json) ? $json : $_POST;
    }
}
