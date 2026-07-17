<?php
require_once __DIR__ . '/includes/db.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: contact.html');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: contact.html?error=1');
    exit;
}

$stmt = db()->prepare(
    'INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)'
);
$stmt->execute([
    mb_substr($name, 0, 100),
    mb_substr($email, 0, 150),
    mb_substr($subject, 0, 200),
    mb_substr($message, 0, 5000),
]);

header('Location: thanks.html');
exit;
