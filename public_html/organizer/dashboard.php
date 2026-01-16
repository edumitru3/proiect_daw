<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/analytics.php';

trackPage($pdo);

// Protecție: doar utilizatorul cu rolul corect
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'organizer') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="/assets/dashboard.css">

</head>
<body>

<h1>Bine ai venit, <?php echo $_SESSION['role']; ?></h1>

<a href="add_festival.php">Adauga festival</a>
</br>
<a href="../public/festivals.php">Festivaluri</a>
</br>
<a href="/contact.php">Contact</a>
</br>
<a href="../auth/logout.php">Logout</a>

</body>
</html>
