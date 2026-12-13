<?php
/**
 * Best Brains Academy — database connection & shared helpers.
 *
 * Credentials live in includes/db-config.php (gitignored, environment-specific).
 * See includes/db-config.sample.php for the cPanel template.
 */

if (!file_exists(__DIR__ . '/db-config.php')) {
    http_response_code(500);
    exit(
        'Site configuration missing: includes/db-config.php was not found. ' .
        'Copy includes/db-config.sample.php to includes/db-config.php and fill in your database details.'
    );
}
require_once __DIR__ . '/db-config.php';

// Production servers should never display raw errors to visitors.
// Set APP_ENV=development in your local environment (or here) to see them.
if (!defined('APP_ENV')) {
    define('APP_ENV', 'production');
}
if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $ex) {
            error_log('BBA DB connection failed: ' . $ex->getMessage());
            http_response_code(500);
            exit('Sorry, the site is temporarily unavailable. Please try again shortly.');
        }
    }
    return $pdo;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** First paragraph of a body, shortened for card previews. */
function excerpt(string $body, int $limit = 150): string
{
    $first = trim(explode("\n", trim($body))[0]);
    if (mb_strlen($first) <= $limit) {
        return $first;
    }
    return rtrim(mb_substr($first, 0, $limit), " ,.;:") . '…';
}

function format_date(string $date): string
{
    return date('F j, Y', strtotime($date));
}

/** Site-wide setting from the settings table (cached per request). */
function setting(string $name, string $default = ''): string
{
    static $all = null;
    if ($all === null) {
        $all = db()->query('SELECT name, value FROM settings')
                   ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    return $all[$name] ?? $default;
}

/** Render the site's social icon links from the settings table. */
function render_social_links(): string
{
    $networks = [
        'facebook'  => ['Facebook',  'fab fa-facebook-f'],
        'twitter'   => ['X',         'fab fa-x-twitter'],
        'instagram' => ['Instagram', 'fab fa-instagram'],
        'youtube'   => ['YouTube',   'fab fa-youtube'],
    ];

    $html = [];
    foreach ($networks as $key => [$label, $icon]) {
        $url = trim(setting($key, '#'));
        if ($url === '' || $url[0] === '#') {
            $href  = '#';
            $attrs = '';
        } else {
            if (!preg_match('#^https?://#i', $url)) {
                $url = strpos($url, ':') === false ? 'https://' . ltrim($url, '/') : '#';
            }
            $href  = $url;
            $attrs = $href !== '#'
                ? ' title="' . e($label) . '" target="_blank" rel="noopener noreferrer"'
                : '';
        }
        $html[] = '<a href="' . e($href) . '" aria-label="' . e($label) . '"' . $attrs . '><i class="' . $icon . '"></i></a>';
    }
    return implode("\n", $html);
}
