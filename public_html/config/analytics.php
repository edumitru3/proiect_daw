<?php
function trackPage($pdo)
{
    $page = basename($_SERVER['PHP_SELF']);
    $userId = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'];

    $stmt = $pdo->prepare(
        "INSERT INTO analytics (page, user_id, ip_address)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([$page, $userId, $ip]);
}
