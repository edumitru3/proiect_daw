<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Festivaluri</title>
</head>
<body>

<h1>Bine ai venit!</h1>

<p>Te-ai autentificat cu succes.</p>

<p>Rolul tău: <?php echo $_SESSION['role']; ?></p>

<a href="../auth/logout.php">Logout</a>

</body>
</html>
