<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



// include DB și PHPMailer
require_once 'config/db.php';
require_once 'mail/mail_cod.php';

$success = false;
$error   = false;

require_once 'config/analytics.php';

trackPage($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name && $email && $message) {

        // --- salvare in baza de date ---
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)"
            );
            $stmt->execute([$name, $email, $message]);
        } catch (Exception $e) {
            $error = "Eroare la salvarea mesajului: " . $e->getMessage();
        }

        // --- trimitere email  ---
        $mailSent = sendContactMail(
            'proiect@edumitru.daw.ssmr.ro',       
            'Mesaj contact - Festival App',
            "Nume: $name\nEmail: $email\n\nMesaj:\n$message",
            $email                      
        );

        if ($mailSent || !$error) {
            $success = true;
        } else {
            $error = "Mesajul nu a putut fi trimis prin email, dar a fost salvat în baza de date.";
        }
    } else {
        $error = "Te rog completează toate câmpurile.";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" href="/assets/contact.css">
</head>
<body>

<div>
<h2>Contact</h2>

<?php if ($success): ?>
    <p style="color:green;">Mesaj trimis cu succes!</p>
<?php elseif ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="name" placeholder="Nume" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <textarea name="message" placeholder="Mesaj" required></textarea><br><br>
    <button type="submit">Trimite</button>
</form>

<br>

<?php $backLink = '/public/dashboard.php'; 

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        $backLink = '/admin/dashboard.php';
    } elseif ($_SESSION['role'] === 'organizer') {
        $backLink = '/organizer/dashboard.php';
    }
}
?>
<a href="<?php echo $backLink; ?>">Înapoi</a>
</div>

</body>
</html>
