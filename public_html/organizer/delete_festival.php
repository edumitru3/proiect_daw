<?php
session_start();
require '../config/db.php';

/* acces permis */
if (
    !isset($_SESSION['role']) ||
    !in_array($_SESSION['role'], ['organizer', 'admin'])
) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("ID invalid.");
}

if ($_SESSION['role'] === 'admin') {
    $stmt = $pdo->prepare("DELETE FROM festivals WHERE id = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare(
        "DELETE FROM festivals WHERE id = ? AND organizer_id = ?"
    );
    $stmt->execute([$id, $_SESSION['user_id']]);
}

/* redirect */
if ($_SESSION['role'] === 'admin') {
    header("Location: ../admin/dashboard.php");
} else {
    header("Location: dashboard.php");
}
exit;
