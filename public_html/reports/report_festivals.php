<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Acces interzis');
}

// date raport
try {
    $totalFestivals = $pdo->query("SELECT COUNT(*) FROM festivals")->fetchColumn();

    $stmt = $pdo->query("
        SELECT u.name, COUNT(f.id) AS total
        FROM festivals f
        JOIN users u ON u.id = f.organizer_id
        GROUP BY u.name
    ");

    if (!$stmt) {
        $err = $pdo->errorInfo();
        die("EROARE SQL: " . $err[2]);
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("EROARE PDO: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Raport Festivaluri</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 60%; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eee; }
        button { margin-top: 20px; padding: 8px 12px; }
    </style>
</head>
<body>

<h1>Raport Festivaluri</h1>

<p><b>Total festivaluri:</b> <?php echo $totalFestivals; ?></p>

<table>
    <tr>
        <th>Organizator</th>
        <th>Număr festivaluri</th>
    </tr>
    <?php foreach ($rows as $r) { ?>
    <tr>
        <td><?php echo htmlspecialchars($r['name']); ?></td>
        <td><?php echo $r['total']; ?></td>
    </tr>
    <?php } ?>
</table>

<button onclick="window.print()">Salvează ca PDF</button>

</body>
</html>
