<?php
require_once __DIR__ . '/includes/db.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: admissions.html');
    exit;
}

$parent  = trim($_POST['parent_name'] ?? '');
$child   = trim($_POST['child_name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$grade   = trim($_POST['grade'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($parent === '' || $child === '' || $phone === '' || $grade === '') {
    header('Location: admissions.html?error=1');
    exit;
}

$stmt = db()->prepare(
    'INSERT INTO enquiries (parent_name, child_name, phone, grade, message) VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([
    mb_substr($parent, 0, 100),
    mb_substr($child, 0, 100),
    mb_substr($phone, 0, 50),
    mb_substr($grade, 0, 60),
    mb_substr($message, 0, 5000),
]);

header('Location: thanks.html');
exit;
