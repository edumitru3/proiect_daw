<?php

session_start();
session_unset();  // șterge toate variabilele din sesiune
session_destroy(); // distruge sesiunea curentă
session_start();  // pornește sesiunea goala

require '../config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($name && $email && $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, ?)"
        );

        try {
            $stmt->execute([$name, $email, $hash, $role]);
            $message = "Cont creat cu succes!";
        } catch (PDOException $e) {
            $message = "Email deja folosit.";
        }
    } else {
        $message = "Completează toate câmpurile.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="/assets/register.css">

</head>
<body>

<div>
<h2>Register</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    <input type="text" name="name" placeholder="Nume" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Parola" required><br><br>

    <select name="role">
        <option value="participant">Participant</option>
        <option value="organizer">Organizator</option>
    </select><br><br>

    <button type="submit">Creează cont</button>
</form>

<a href="login.php">Ai deja cont? Login</a>
</div>

</body>
</html>
