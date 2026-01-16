<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/weather.php';
require_once __DIR__ . '/../config/analytics.php';

// tracking vizitatori
trackPage($pdo);

// preluăm toate festivalurile
$stmt = $pdo->query(
    "SELECT f.*, u.name AS organizer
     FROM festivals f
     JOIN users u ON f.organizer_id = u.id"
);
$festivals = $stmt->fetchAll(PDO::FETCH_ASSOC);

// linkul pentru "Înapoi" în funcție de rol
$backLink = 'dashboard.php';
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        $backLink = '../admin/dashboard.php';
    } elseif ($_SESSION['role'] === 'organizer') {
        $backLink = '../organizer/dashboard.php';
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Festivaluri</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; padding:20px; }
        .festival-card { background:#fff; border:1px solid #ddd; padding:15px; margin-bottom:15px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); }
        .festival-card h3 { margin-bottom:8px; }
        .festival-card p { margin-bottom:5px; }
        a { color:#4CAF50; text-decoration:none; margin-right:10px; }
        a:hover { text-decoration:underline; }
    </style>
</head>
<body>

<h1>Festivaluri</h1>

<?php foreach ($festivals as $f): ?>
    <div class="festival-card">
        <h3><?php echo htmlspecialchars($f['name']); ?></h3>
        <p><?php echo htmlspecialchars($f['description']); ?></p>
        <p><b>Locație:</b> <?php echo htmlspecialchars($f['location']); ?></p>
        <p><b>Vreme:</b> <?php echo getWeather($f['location']); ?></p>
        <p><b>Perioadă:</b> <?php echo $f['start_date']; ?> - <?php echo $f['end_date']; ?></p>
        <p><b>Organizator:</b> <?php echo htmlspecialchars($f['organizer']); ?></p>

        <?php if (
            isset($_SESSION['role']) &&
            (
                ($_SESSION['role'] === 'organizer' && $_SESSION['user_id'] == $f['organizer_id'])
                || $_SESSION['role'] === 'admin'
            )
        ): ?>
            <a href="../organizer/edit_festival.php?id=<?php echo $f['id']; ?>">Edit</a>
            <a href="../organizer/delete_festival.php?id=<?php echo $f['id']; ?>"
               onclick="return confirm('Sigur ștergi acest festival?');">Delete</a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<a href="<?php echo $backLink; ?>">Înapoi</a>

</body>
</html>
