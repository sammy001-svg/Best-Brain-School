<?php
/**
 * Best Brains Academy — database connection & shared helpers.
 * XAMPP defaults: change DB_USER / DB_PASS when deploying to a live server.
 */

const DB_HOST = '127.0.0.1';
const DB_NAME = 'bba_school';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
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
