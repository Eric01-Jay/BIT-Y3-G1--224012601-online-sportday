<?php
declare(strict_types=1);
namespace App\Support;

final class View
{
    public static function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/' . $template . '.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    /** Escape for HTML output (XSS defence). */
    public static function e(mixed $v): string
    {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }

    public static function redirect(string $to): void
    {
        if (str_starts_with($to, '/') && !str_starts_with($to, '//')) $to = Url::to($to);
        header('Location: ' . $to, true, 303);
        exit;
    }
}
