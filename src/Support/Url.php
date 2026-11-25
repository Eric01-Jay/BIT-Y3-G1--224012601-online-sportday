<?php
declare(strict_types=1);
namespace App\Support;

/**
 * Makes the app work both at the web root (http://localhost:8000/) and inside a
 * sub-folder (http://localhost/BIT-Y3-G1-224012601-SportsDay/), e.g. XAMPP htdocs.
 */
final class Url
{
    private static ?string $base = null;

    /** URL prefix of the project: '' at the web root, '/FolderName' in a sub-folder. */
    public static function base(): string
    {
        if (self::$base !== null) return self::$base;
        // PHP built-in server (docroot = public/): SCRIPT_NAME is the request path, so no prefix.
        if (PHP_SAPI === 'cli-server') return self::$base = '';
        $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
        if (str_ends_with($dir, '/public')) $dir = substr($dir, 0, -7);   // /Folder/public -> /Folder
        return self::$base = $dir;
    }

    /** Prefix an app-absolute path such as "/login.php" with the base. */
    public static function to(string $path): string
    {
        return self::base() . $path;
    }

    /** Request path with the base (and a direct "/public" segment) removed, e.g. "/login.php". */
    public static function path(): string
    {
        $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $b = self::base();
        if ($b !== '') {
            if (strncasecmp($p, $b, strlen($b)) === 0) $p = substr($p, strlen($b));
            if (strncasecmp($p, '/public', 7) === 0 && (strlen($p) === 7 || $p[7] === '/')) $p = substr($p, 7);
        }
        return rtrim($p, '/') ?: '/';
    }
}
